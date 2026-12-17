<?php

namespace App\Services;

use App\Models\Rental;
use App\Models\WhatsAppReminderLog;
use App\Models\WhatsAppSetting;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppReminderService
{
    /**
     * Mengambil daftar sewa aktif yang memenuhi kriteria pengingat hari ini
     * dan belum pernah dikirimi pengingat jenis yang sama di bulan ini.
     *
     * @return Collection<int, array{rental: Rental, type: string, due_date: Carbon, phone: string, message: string}>
     */
    public function findDueReminders(WhatsAppSetting $setting, ?Carbon $today = null): Collection
    {
        $today = ($today ?? now('Asia/Jakarta'))->copy()->startOfDay();
        $year = $today->year;
        $month = $today->month;

        $activeRentals = Rental::active()
            ->with([
                'room',
                'tenant',
                'payments' => fn ($query) => $query
                    ->where('billing_year', $year)
                    ->where('billing_month', $month),
            ])
            ->get();

        $alreadySentKeys = WhatsAppReminderLog::query()
            ->where('billing_year', $year)
            ->where('billing_month', $month)
            ->whereIn('status', $setting->usesFonnte()
                ? [WhatsAppReminderLog::STATUS_SENT]
                : [WhatsAppReminderLog::STATUS_SENT, WhatsAppReminderLog::STATUS_SIMULATED])
            ->get(['rental_id', 'reminder_type'])
            ->map(fn (WhatsAppReminderLog $log) => $log->rental_id . ':' . $log->reminder_type)
            ->flip();

        $dueList = collect();

        foreach ($activeRentals as $rental) {
            if ($rental->paymentFor($year, $month) !== null) {
                continue;
            }

            $phone = $rental->tenant?->normalizedPhone();
            if (! $phone) {
                continue;
            }

            $dueDate = $rental->dueDateFor($year, $month);
            $daysUntilDue = (int) $today->diffInDays($dueDate, false);
            $reminderType = $this->resolveReminderType($setting, $daysUntilDue);

            if ($reminderType === null) {
                continue;
            }

            if ($alreadySentKeys->has($rental->id . ':' . $reminderType)) {
                continue;
            }

            $dueList->push([
                'rental' => $rental,
                'type' => $reminderType,
                'due_date' => $dueDate,
                'phone' => $phone,
                'message' => $this->renderMessage($setting, $rental, $reminderType, $dueDate),
            ]);
        }

        return $dueList;
    }

    public function resolveReminderType(WhatsAppSetting $setting, int $daysUntilDue): ?string
    {
        if ($setting->send_h_minus_3 && $daysUntilDue === 3) {
            return WhatsAppReminderLog::TYPE_H_MINUS_3;
        }

        if ($setting->send_due_day && $daysUntilDue === 0) {
            return WhatsAppReminderLog::TYPE_DUE_DAY;
        }

        if ($setting->send_overdue && $daysUntilDue === -$setting->overdue_days) {
            return WhatsAppReminderLog::TYPE_OVERDUE;
        }

        return null;
    }

    public function renderMessage(
        WhatsAppSetting $setting,
        Rental $rental,
        string $reminderType,
        Carbon $dueDate,
    ): string {
        $template = trim($setting->message_template) !== ''
            ? $setting->message_template
            : WhatsAppSetting::DEFAULT_TEMPLATE;

        $statusText = match ($reminderType) {
            WhatsAppReminderLog::TYPE_H_MINUS_3 => '3 hari lagi jatuh tempo',
            WhatsAppReminderLog::TYPE_DUE_DAY => 'jatuh tempo hari ini',
            WhatsAppReminderLog::TYPE_OVERDUE => 'melewati jatuh tempo',
            default => 'pengingat pembayaran',
        };

        $replacements = [
            '{nama}' => $rental->tenant->name,
            '{kamar}' => (string) $rental->room->room_number,
            '{bulan}' => $dueDate->locale('id')->translatedFormat('F Y'),
            '{nominal}' => number_format($rental->monthly_price, 0, ',', '.'),
            '{jatuh_tempo}' => $dueDate->locale('id')->translatedFormat('d F Y'),
            '{status}' => $statusText,
        ];

        return strtr($template, $replacements);
    }

    /**
     * Menjalankan pengiriman pengingat terjadwal dengan jeda acak anti-spam.
     *
     * @return array{enabled: bool, total: int, sent: int, simulated: int, failed: int, message: string}
     */
    public function runScheduled(
        ?Carbon $today = null,
        bool $force = false,
        bool $skipDelay = false,
    ): array {
        $setting = WhatsAppSetting::current();

        if (! $setting->is_enabled && ! $force) {
            return [
                'enabled' => false,
                'total' => 0,
                'sent' => 0,
                'simulated' => 0,
                'failed' => 0,
                'message' => 'Pengingat WhatsApp otomatis sedang nonaktif.',
            ];
        }

        $today = ($today ?? now('Asia/Jakarta'))->copy()->startOfDay();
        $dueReminders = $this->findDueReminders($setting, $today);

        if ($dueReminders->isEmpty()) {
            return [
                'enabled' => true,
                'total' => 0,
                'sent' => 0,
                'simulated' => 0,
                'failed' => 0,
                'message' => 'Tidak ada pengingat yang perlu dikirim hari ini.',
            ];
        }

        $sent = 0;
        $simulated = 0;
        $failed = 0;
        $count = $dueReminders->count();

        foreach ($dueReminders->values() as $index => $item) {
            $log = $this->dispatchReminder($setting, $item, $today->year, $today->month);

            if ($log->status === WhatsAppReminderLog::STATUS_SENT) {
                $sent++;
            } elseif ($log->status === WhatsAppReminderLog::STATUS_SIMULATED) {
                $simulated++;
            } else {
                $failed++;
            }

            // Jeda acak anti-spam hanya saat kirim sungguhan via Fonnte dan masih ada pesan berikutnya
            if (! $skipDelay && $setting->usesFonnte() && $index < $count - 1) {
                $min = max(1, min($setting->min_delay_seconds, $setting->max_delay_seconds));
                $max = max($min, $setting->max_delay_seconds);
                sleep(random_int($min, $max));
            }
        }

        $summaryParts = [];
        if ($sent > 0) {
            $summaryParts[] = "{$sent} terkirim via Fonnte";
        }
        if ($simulated > 0) {
            $summaryParts[] = "{$simulated} disimulasikan (mode aman)";
        }
        if ($failed > 0) {
            $summaryParts[] = "{$failed} gagal";
        }

        return [
            'enabled' => true,
            'total' => $count,
            'sent' => $sent,
            'simulated' => $simulated,
            'failed' => $failed,
            'message' => 'Selesai: ' . implode(', ', $summaryParts) . '.',
        ];
    }

    /**
     * @param array{rental: Rental, type: string, due_date: Carbon, phone: string, message: string} $item
     */
    protected function dispatchReminder(
        WhatsAppSetting $setting,
        array $item,
        int $year,
        int $month,
    ): WhatsAppReminderLog {
        /** @var Rental $rental */
        $rental = $item['rental'];
        $phone = $item['phone'];
        $message = $item['message'];

        if (! $setting->usesFonnte()) {
            Log::info('[MiniKos WA Simulasi] Pengingat tagihan', [
                'phone' => $phone,
                'tenant' => $rental->tenant->name,
                'room' => $rental->room->room_number,
                'type' => $item['type'],
                'message' => $message,
            ]);

            return WhatsAppReminderLog::create([
                'rental_id' => $rental->id,
                'tenant_id' => $rental->tenant_id,
                'billing_year' => $year,
                'billing_month' => $month,
                'reminder_type' => $item['type'],
                'phone' => $phone,
                'message' => $message,
                'driver' => WhatsAppSetting::DRIVER_LOG,
                'status' => WhatsAppReminderLog::STATUS_SIMULATED,
                'provider_response' => 'Mode simulasi aktif (pesan dicatat di log tanpa dikirim ke WhatsApp).',
                'sent_at' => now(),
            ]);
        }

        $token = config('services.fonnte.token');
        $endpoint = config('services.fonnte.endpoint', 'https://api.fonnte.com/send');

        if (blank($token)) {
            return WhatsAppReminderLog::create([
                'rental_id' => $rental->id,
                'tenant_id' => $rental->tenant_id,
                'billing_year' => $year,
                'billing_month' => $month,
                'reminder_type' => $item['type'],
                'phone' => $phone,
                'message' => $message,
                'driver' => WhatsAppSetting::DRIVER_FONNTE,
                'status' => WhatsAppReminderLog::STATUS_FAILED,
                'provider_response' => 'FONNTE_TOKEN belum diisi di file .env.',
                'sent_at' => now(),
            ]);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
                ->asForm()
                ->timeout(15)
                ->post($endpoint, [
                    'target' => $phone,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            $json = $response->json();
            $isSuccess = $response->successful() && (bool) ($json['status'] ?? false);

            return WhatsAppReminderLog::create([
                'rental_id' => $rental->id,
                'tenant_id' => $rental->tenant_id,
                'billing_year' => $year,
                'billing_month' => $month,
                'reminder_type' => $item['type'],
                'phone' => $phone,
                'message' => $message,
                'driver' => WhatsAppSetting::DRIVER_FONNTE,
                'status' => $isSuccess ? WhatsAppReminderLog::STATUS_SENT : WhatsAppReminderLog::STATUS_FAILED,
                'provider_response' => is_array($json)
                    ? json_encode($json, JSON_UNESCAPED_UNICODE)
                    : mb_substr($response->body(), 0, 500),
                'sent_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::error('[MiniKos WA Fonnte Error] ' . $e->getMessage(), [
                'phone' => $phone,
                'rental_id' => $rental->id,
            ]);

            return WhatsAppReminderLog::create([
                'rental_id' => $rental->id,
                'tenant_id' => $rental->tenant_id,
                'billing_year' => $year,
                'billing_month' => $month,
                'reminder_type' => $item['type'],
                'phone' => $phone,
                'message' => $message,
                'driver' => WhatsAppSetting::DRIVER_FONNTE,
                'status' => WhatsAppReminderLog::STATUS_FAILED,
                'provider_response' => mb_substr($e->getMessage(), 0, 500),
                'sent_at' => now(),
            ]);
        }
    }
}

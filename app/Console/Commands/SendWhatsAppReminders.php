<?php

namespace App\Console\Commands;

use App\Services\WhatsAppReminderService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendWhatsAppReminders extends Command
{
    protected $signature = 'minikos:send-whatsapp-reminders
        {--force : Jalankan meskipun pengaturan otomatis sedang nonaktif}
        {--date= : Simulasikan tanggal tertentu (format YYYY-MM-DD)}
        {--no-delay : Lewati jeda acak antar pesan (untuk pengujian)}';

    protected $description = 'Kirim pengingat pembayaran kos otomatis ke WhatsApp penghuni yang mendekati atau melewati jatuh tempo';

    public function handle(WhatsAppReminderService $service): int
    {
        $dateOption = $this->option('date');
        $today = $dateOption
            ? Carbon::createFromFormat('Y-m-d', $dateOption, 'Asia/Jakarta')->startOfDay()
            : now('Asia/Jakarta')->startOfDay();

        $result = $service->runScheduled(
            today: $today,
            force: (bool) $this->option('force'),
            skipDelay: (bool) $this->option('no-delay'),
        );

        $this->info($result['message']);

        return $result['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}

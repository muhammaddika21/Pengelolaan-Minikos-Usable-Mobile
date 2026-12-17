<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppSetting extends Model
{
    public const DRIVER_LOG = 'log';
    public const DRIVER_FONNTE = 'fonnte';

    public const DEFAULT_TEMPLATE = "Halo {nama}, izin mengingatkan pembayaran kos Kamar {kamar} bulan {bulan} sebesar Rp {nominal} ({status}, jatuh tempo {jatuh_tempo}). Terima kasih.";

    protected $table = 'whatsapp_settings';

    protected $fillable = [
        'is_enabled',
        'driver',
        'send_h_minus_3',
        'send_due_day',
        'send_overdue',
        'overdue_days',
        'send_time',
        'min_delay_seconds',
        'max_delay_seconds',
        'message_template',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'send_h_minus_3' => 'boolean',
            'send_due_day' => 'boolean',
            'send_overdue' => 'boolean',
            'overdue_days' => 'integer',
            'min_delay_seconds' => 'integer',
            'max_delay_seconds' => 'integer',
        ];
    }

    public static function current(): self
    {
        $setting = static::query()->first();

        if ($setting) {
            return $setting;
        }

        return static::query()->create([
            'is_enabled' => false,
            'driver' => self::DRIVER_LOG,
            'send_h_minus_3' => true,
            'send_due_day' => true,
            'send_overdue' => false,
            'overdue_days' => 1,
            'send_time' => '08:00',
            'min_delay_seconds' => 10,
            'max_delay_seconds' => 20,
            'message_template' => self::DEFAULT_TEMPLATE,
        ]);
    }

    public function usesFonnte(): bool
    {
        return $this->driver === self::DRIVER_FONNTE;
    }

    public static function hasFonnteToken(): bool
    {
        return filled(config('services.fonnte.token'));
    }
}

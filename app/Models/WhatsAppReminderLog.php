<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppReminderLog extends Model
{
    public const TYPE_H_MINUS_3 = 'h_minus_3';
    public const TYPE_DUE_DAY = 'due_day';
    public const TYPE_OVERDUE = 'overdue';

    public const STATUS_SENT = 'sent';
    public const STATUS_SIMULATED = 'simulated';
    public const STATUS_FAILED = 'failed';

    protected $table = 'whatsapp_reminder_logs';

    protected $fillable = [
        'rental_id',
        'tenant_id',
        'billing_year',
        'billing_month',
        'reminder_type',
        'phone',
        'message',
        'driver',
        'status',
        'provider_response',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'billing_year' => 'integer',
            'billing_month' => 'integer',
            'sent_at' => 'datetime',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function typeLabel(): string
    {
        return match ($this->reminder_type) {
            self::TYPE_H_MINUS_3 => 'Pengingat H-3',
            self::TYPE_DUE_DAY => 'Jatuh Tempo Hari Ini',
            self::TYPE_OVERDUE => 'Telat Bayar',
            default => $this->reminder_type,
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_SENT => 'Terkirim',
            self::STATUS_SIMULATED => 'Simulasi',
            self::STATUS_FAILED => 'Gagal',
            default => $this->status,
        };
    }
}

<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rental extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_ENDED = 'ended';

    protected $fillable = [
        'room_id',
        'tenant_id',
        'start_date',
        'end_date',
        'due_day',
        'monthly_price',
        'status',
        'key_returned',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'due_day' => 'integer',
            'monthly_price' => 'integer',
            'key_returned' => 'boolean',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeUnreturnedKeys(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ENDED)
            ->where('key_returned', false);
    }

    /**
     * Menghitung tanggal jatuh tempo untuk bulan & tahun tertentu.
     * Menangani kasus tanggal 29/30/31 di bulan yang lebih pendek (misal Februari).
     */
    public function dueDateFor(int $year, int $month): Carbon
    {
        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $day = min($this->due_day, $daysInMonth);

        return Carbon::createFromDate($year, $month, $day)->startOfDay();
    }

    /**
     * Mengambil data pembayaran untuk bulan & tahun tertentu (aman dari N+1 jika payments sudah di-load).
     */
    public function paymentFor(int $year, int $month): ?Payment
    {
        if ($this->relationLoaded('payments')) {
            return $this->payments->first(
                fn (Payment $payment) => $payment->billing_year === $year && $payment->billing_month === $month
            );
        }

        return $this->payments()
            ->where('billing_year', $year)
            ->where('billing_month', $month)
            ->first();
    }

    /**
     * Status tagihan untuk bulan & tahun tertentu:
     * - 'paid'     : sudah lunas
     * - 'overdue'  : melewati tanggal jatuh tempo
     * - 'due_soon' : H-3 sampai hari H jatuh tempo
     * - 'upcoming' : belum mendekati jatuh tempo
     */
    public function billingStatusFor(int $year, int $month, ?Carbon $today = null): string
    {
        if ($this->paymentFor($year, $month) !== null) {
            return 'paid';
        }

        $today = ($today ?? now())->copy()->startOfDay();
        $dueDate = $this->dueDateFor($year, $month);

        if ($today->gt($dueDate)) {
            return 'overdue';
        }

        if ($today->diffInDays($dueDate, false) <= 3) {
            return 'due_soon';
        }

        return 'upcoming';
    }
}

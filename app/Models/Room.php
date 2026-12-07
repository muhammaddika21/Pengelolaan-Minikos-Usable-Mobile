<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_OCCUPIED = 'occupied';
    public const STATUS_MAINTENANCE = 'maintenance';

    protected $fillable = [
        'room_number',
        'monthly_price',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'integer',
        ];
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function activeRental(): HasOne
    {
        return $this->hasOne(Rental::class)->where('status', Rental::STATUS_ACTIVE);
    }

    public function scopeOrderByNumber(Builder $query): Builder
    {
        return $query->orderByRaw('CAST(room_number AS UNSIGNED) ASC')
            ->orderBy('room_number');
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'Kosong',
            self::STATUS_OCCUPIED => 'Terisi',
            self::STATUS_MAINTENANCE => 'Perbaikan',
            default => ucfirst($this->status),
        };
    }
}

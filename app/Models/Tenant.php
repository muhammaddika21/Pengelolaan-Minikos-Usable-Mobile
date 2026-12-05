<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tenant extends Model
{
    use HasFactory;

    public const MARITAL_SINGLE = 'single';
    public const MARITAL_MARRIED = 'married';

    protected $fillable = [
        'name',
        'phone',
        'marital_status',
        'spouse_name',
        'ktp_path',
        'kk_path',
        'marriage_book_path',
        'notes',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function activeRental(): HasOne
    {
        return $this->hasOne(Rental::class)->where('status', Rental::STATUS_ACTIVE);
    }

    public function isMarried(): bool
    {
        return $this->marital_status === self::MARITAL_MARRIED;
    }

    public function maritalStatusLabel(): string
    {
        return $this->isMarried() ? 'Menikah' : 'Belum Menikah';
    }

    public function hasRequiredDocuments(): bool
    {
        if ($this->isMarried()) {
            return filled($this->ktp_path)
                && filled($this->kk_path)
                && filled($this->marriage_book_path);
        }

        return filled($this->ktp_path);
    }

    public function whatsappUrl(): ?string
    {
        if (blank($this->phone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->phone);

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }
}

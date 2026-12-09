<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const PLATFORM_FEE_RATE = 0.10;

    protected $fillable = [
        'checkout_group_id',
        'user_id',
        'restaurant_id',
        'voucher_code',
        'payment_method',
        'total_amount',
        'biaya_tambahan',
        'status',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
            'biaya_tambahan' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public static function calculateBiayaTambahan(int $subtotal): int
    {
        return (int) round(max(0, $subtotal) * self::PLATFORM_FEE_RATE);
    }

    public function getSubtotalAmountAttribute(): int
    {
        return max(0, (int) $this->total_amount - (int) ($this->biaya_tambahan ?? 0));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function getPaymentLabelAttribute(): string
    {
        if ($this->payment?->status === 'paid') {
            return 'Lunas';
        }

        return $this->payment_method === 'QRIS' ? 'Menunggu Verifikasi' : 'Menunggu Konfirmasi Cash';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'Selesai';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Restaurant extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'slug',
        'nama',
        'lokasi',
        'phone',
        'latitude',
        'longitude',
        'gmaps_url',
        'kategori',
        'description',
        'jam_tutup',
        'jam_buka',
        'is_blacklisted',
        'is_verified',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_blacklisted' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function getIsClosedAttribute(): bool
    {
        if (!$this->jam_tutup) {
            return false;
        }

        $currentTime = now('Asia/Jakarta');
        $closingTime = $currentTime->copy()->setTimeFromTimeString($this->jam_tutup);

        if ($this->jam_buka) {
            $openingTime = $currentTime->copy()->setTimeFromTimeString($this->jam_buka);

            if ($openingTime->greaterThan($closingTime)) {
                return $currentTime->greaterThanOrEqualTo($closingTime) && $currentTime->lessThan($openingTime);
            }

            return $currentTime->lessThan($openingTime) || $currentTime->greaterThanOrEqualTo($closingTime);
        }

        return $currentTime->greaterThanOrEqualTo($closingTime);
    }

    public function getAverageRatingAttribute(): float
    {
        if ($this->relationLoaded('reviews')) {
            if ($this->reviews->isEmpty()) {
                return 0.0;
            }
            return round($this->reviews->avg('rating'), 1);
        }

        return round((float) ($this->reviews()->avg('rating') ?? 0), 1);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->gambar && str_starts_with($this->gambar, 'http')) {
            return $this->gambar;
        }
        if ($this->gambar) {
            return asset($this->gambar);
        }

        return 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600&auto=format&fit=crop';
    }

    public function getGoogleMapsDirectUrlAttribute(): string
    {
        if ($this->latitude !== null && $this->longitude !== null) {
            return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
        }

        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->nama . ' ' . $this->lokasi);
    }
}

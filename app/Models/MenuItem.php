<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'restaurant_id',
        'nama',
        'harga_asli',
        'harga_diskon',
        'stok',
        'tanggal',
        'jam_masak',
        'kelayakan',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'harga_asli' => 'integer',
            'harga_diskon' => 'integer',
            'stok' => 'integer',
            'tanggal' => 'date',
        ];
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->harga_asli <= 0 || $this->harga_diskon >= $this->harga_asli) {
            return 0;
        }

        return (int) round((($this->harga_asli - $this->harga_diskon) / $this->harga_asli) * 100);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->gambar && str_starts_with($this->gambar, 'http')) {
            return $this->gambar;
        }
        if ($this->gambar) {
            return asset($this->gambar);
        }

        return $this->restaurant?->image_url
            ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop';
    }
}

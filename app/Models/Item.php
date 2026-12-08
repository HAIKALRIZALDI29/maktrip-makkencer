<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'kategori',
        'jenis',
        'deskripsi',
        'stok_total',
        'tarif_harian',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'stok_total' => 'integer',
            'tarif_harian' => 'integer',
        ];
    }

    public function bookingItems(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('images/maktrip-logo.png');
        }

        $path = ltrim($this->gambar, '/');

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }

    public function stokTersedia(string $tanggalMulai, string $tanggalSelesai): int
    {
        $terpakai = (int) $this->bookingItems()
            ->whereHas('booking', function ($query) use ($tanggalMulai, $tanggalSelesai) {
                $query->where('status', 'confirmed')
                    ->whereDate('tanggal_mulai', '<=', $tanggalSelesai)
                    ->whereDate('tanggal_selesai', '>=', $tanggalMulai);
            })
            ->sum('jumlah_unit');

        return max(0, $this->stok_total - $terpakai);
    }
}

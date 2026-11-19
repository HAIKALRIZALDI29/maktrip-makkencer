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

    public function bookingItems(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function stokTersedia(string $tanggalMulai, string $tanggalSelesai): int
    {
        $terpakai = $this->bookingItems()
            ->whereHas('booking', function ($query) use ($tanggalMulai, $tanggalSelesai) {
                $query->where('status', 'confirmed')
                    ->whereDate('tanggal_mulai', '<=', $tanggalSelesai)
                    ->whereDate('tanggal_selesai', '>=', $tanggalMulai);
            })
            ->sum('jumlah_unit');

        return max(0, $this->stok_total - $terpakai);
    }
}
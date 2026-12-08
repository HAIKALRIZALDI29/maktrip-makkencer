<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingItem extends Model
{
    protected $fillable = [
        'booking_id',
        'item_id',
        'jumlah_unit',
        'harga_satuan',
        'subtotal',
        'kondisi_kembali',
        'biaya_penggantian',
        'catatan_kondisi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_unit' => 'integer',
            'harga_satuan' => 'integer',
            'subtotal' => 'integer',
            'biaya_penggantian' => 'integer',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
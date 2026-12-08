<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cancellation extends Model
{
    protected $fillable = [
        'booking_id',
        'alasan',
        'status',
        'nominal_refund',
        'catatan_admin',
        'diproses_oleh',
    ];

    protected function casts(): array
    {
        return [
            'nominal_refund' => 'integer',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}
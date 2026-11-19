<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class StaffLog extends Model
{
    protected $fillable = [
        'user_id',
        'aksi',
        'deskripsi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $aksi, string $deskripsi): void
    {
        if (Auth::check()) {
            self::create([
                'user_id' => Auth::id(),
                'aksi' => $aksi,
                'deskripsi' => $deskripsi,
            ]);
        }
    }
}
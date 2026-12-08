<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'konten',
        'gambar',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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
}

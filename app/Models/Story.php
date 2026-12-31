<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected $fillable = [
        'judul_cerita',
        'isi_cerita',
        'rekomendasi_warna',
    ];

    protected $casts = [
        'rekomendasi_warna' => 'array',
    ];
}

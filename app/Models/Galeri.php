<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeris';

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'gambar',
        'tanggal_kegiatan',
        'status',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];
}
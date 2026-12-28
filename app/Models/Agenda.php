<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'agendas';

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'tanggal_mulai',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'gambar',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
    ];
}
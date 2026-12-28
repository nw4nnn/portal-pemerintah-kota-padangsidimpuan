<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanWebsite extends Model
{
    protected $table = 'pengaturan_websites';

    protected $fillable = [
        'nama_website',
        'nama_instansi',
        'logo',
        'deskripsi',
        'alamat',
        'telepon',
        'email',
        'facebook',
        'instagram',
        'youtube',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opd extends Model
{
    protected $table = 'opds';

    protected $fillable = [
        'nama_opd',
        'slug',
        'deskripsi',
        'ikon',
        'website',
        'status',
    ];
}
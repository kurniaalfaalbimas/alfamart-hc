<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananHumanCapital extends Model
{
    protected $table = 'layanan_human_capitals';

    protected $fillable = [
        'nama_layanan',
        'kategori',
        'slug',
        'deskripsi',
        'gambar',
        'target_pengguna',
        'status',
    ];
}

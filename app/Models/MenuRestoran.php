<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuRestoran extends Model
{
    protected $fillable = [
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
        'level_pedas',
    ];
}
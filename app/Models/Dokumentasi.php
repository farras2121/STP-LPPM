<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    use HasFactory;

    protected $table = 'dokumentasi'; // <-- tambahkan ini

    protected $fillable = [
        'judul', 'kategori', 'deskripsi', 'gambar', 'tanggal'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];
}

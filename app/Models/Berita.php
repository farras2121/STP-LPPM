<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul', 
        'kategori', 
        'tanggal',  // Tambahkan field tanggal
        'gambar', 
        'gambar_detail',
        'deskripsi_singkat', 
        'konten', 
        'user_id'
    ];

    // Cast tanggal sebagai date agar Laravel menanganinya dengan benar
    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
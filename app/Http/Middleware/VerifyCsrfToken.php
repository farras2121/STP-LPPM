<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * Jika Anda ingin menonaktifkan pemeriksaan CSRF untuk rute tertentu, 
     * tambahkan path-nya ke array ini.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Rute untuk mengunggah berita ditambahkan di sini.
        // Ini adalah langkah DEBUGGING untuk melewati error 419.
        // Hapus rute ini setelah error upload 500/lainnya teratasi!
        'admin/berita/upload',
        
        // Pengecualian rute lainnya (jika ada)
    ];
}
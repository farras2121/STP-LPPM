<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Pastikan Model User diimport

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Panggil UserSeeder untuk membuat akun admin dan dosen
        $this->call([
            UserSeeder::class, 
            // Tambahkan seeder lain di sini jika ada
        ]); 

        // Kode User::create() yang lama sudah dihapus atau diganti dengan pemanggilan di atas.
    }
}
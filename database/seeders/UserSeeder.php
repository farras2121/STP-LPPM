<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek dulu apakah user admin sudah ada
        if (!User::where('email', 'admin@lppm.ac.id')->exists()) {
            User::create([
                'name' => 'Admin LPPM',
                'email' => 'admin@lppm.ac.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }  
    }
}

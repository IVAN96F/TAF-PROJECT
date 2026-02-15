<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus user lama biar gak duplikat (opsional)
        // User::truncate(); 

        User::create([
            'name' => 'Admin Ganteng',
            'email' => 'admin@toko.com',
            'password' => Hash::make('admin123'), // Passwordnya ini
            'role' => 'admin', // Role Admin
            'no_hp' => '08123456789',
            'alamat' => 'Kantor Pusat Shopee Lite'
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Gunakan model

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // HAPUS data lama jika ada
        DB::table('users')->delete();

        // 1. ADMIN DEFAULT (sesuai permintaanmu)
        User::create([
            'nama_lengkap' => 'Administrator', // PASTIKAN field ini sesuai migration
            'email' => 'admin@layanan.com',
            'password' => Hash::make('admin123'),
            'telepon' => '081234567890',
            'alamat' => 'Kantor Pemerintah Kota',
            'role' => 'admin',
        ]);

        // 2. USER BIASA UNTUK TESTING (3-5 user)
        User::create([
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'telepon' => '081234567891',
            'alamat' => 'Jl. Merdeka No. 45, Jakarta',
            'role' => 'user',
        ]);

        User::create([
            'nama_lengkap' => 'Sari Dewi',
            'email' => 'sari@example.com',
            'password' => Hash::make('password123'),
            'telepon' => '081234567892',
            'alamat' => 'Jl. Sudirman No. 12, Bandung',
            'role' => 'user',
        ]);

    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Admin Kopdes',
            'email' => 'admin@kopdes.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'unit' => null,
        ]);

        // 2. Buat Akun Petugas (Contoh: Sembako & Simpan Pinjam)
        User::create([
            'name' => 'Petugas Sembako',
            'email' => 'petugas.sembako@kopdes.test',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'unit' => 'sembako',
        ]);

        User::create([
            'name' => 'Petugas Simpan Pinjam',
            'email' => 'petugas.simpanpinjam@kopdes.test',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'unit' => 'simpanpinjam',
        ]);
    }
}
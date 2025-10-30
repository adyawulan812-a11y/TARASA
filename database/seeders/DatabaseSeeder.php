<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // ← TAMBAH INI
use App\Models\Kategori;
use App\Models\Anggota;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@gmail.com',
            'role' => '1',
            'status' => 0,
            'hp' => '081234567891',
            'password' => bcrypt('@P55word'),
        ]);

        User::create([
            'nama' => 'Nawonie',
            'email' => 'nawonie@gmail.com',
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('@P55word'),
        ]);
    }
}

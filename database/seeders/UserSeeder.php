<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator TARASA',
            'email' => 'admin@adm.tarasa',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Manajer TARASA',
            'email' => 'manajer@viewer.tarasa',
            'password' => Hash::make('password123'),
            'role' => 'viewer',
        ]);
    }
}
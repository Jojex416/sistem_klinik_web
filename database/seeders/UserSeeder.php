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
            'name'     => 'Admin',
            'email'    => 'admin@klinik.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Dokter Satu',
            'email'    => 'dokter@klinik.com',
            'password' => Hash::make('password123'),
            'role'     => 'dokter',
        ]);

        User::create([
            'name'     => 'Apoteker Satu',
            'email'    => 'apoteker@klinik.com',
            'password' => Hash::make('password123'),
            'role'     => 'apoteker',
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin123@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 123',
            'is_active' => true,
        ]);

        // Create petugas user
        \App\Models\User::create([
            'name' => 'Petugas Sekolah',
            'email' => 'petugas@school.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'phone' => '081234567891',
            'address' => 'Jl. Contoh No. 124',
            'is_active' => true,
        ]);
    }
}

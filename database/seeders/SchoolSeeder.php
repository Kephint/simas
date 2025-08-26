<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\School::create([
            'name' => 'SMA Negeri 1 Contoh',
            'npsn' => '12345678',
            'address' => 'Jl. Pendidikan No. 1, Kota Contoh',
            'phone' => '(021) 1234567',
            'email' => 'info@sman1contoh.sch.id',
            'website' => 'www.sman1contoh.sch.id',
            'principal_name' => 'Dr. Contoh S.Pd, M.Pd',
            'principal_nip' => '196501011990031001',
            'description' => 'Sekolah Menengah Atas Negeri yang berkomitmen untuk memberikan pendidikan berkualitas',
        ]);
    }
}

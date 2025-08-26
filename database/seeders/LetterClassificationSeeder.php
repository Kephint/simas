<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LetterClassificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classifications = [
            ['name' => 'Surat Undangan', 'code' => 'UND'],
            ['name' => 'Surat Pemberitahuan', 'code' => 'PBT'],
            ['name' => 'Surat Permohonan', 'code' => 'PMH'],
            ['name' => 'Surat Keputusan', 'code' => 'KPT'],
            ['name' => 'Surat Edaran', 'code' => 'EDR'],
            ['name' => 'Surat Tugas', 'code' => 'TGS'],
            ['name' => 'Surat Keterangan', 'code' => 'KTR'],
            ['name' => 'Surat Rekomendasi', 'code' => 'RKM'],
        ];

        foreach ($classifications as $classification) {
            \App\Models\LetterClassification::create($classification);
        }
    }
}

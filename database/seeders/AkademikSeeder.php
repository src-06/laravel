<?php

namespace Database\Seeders;

use App\Models\Ktm;
use App\Models\Nilai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AkademikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ktm::insert([
            [
                'id_mahasiswa' => 1,
                'nomor_kartu' => 'KTM-2026-001',
                'berlaku_hingga' => '2030-08-31'
            ],
            [
                'id_mahasiswa' => 2,
                'nomor_kartu' => 'KTM-2026-002',
                'berlaku_hingga' => '2030-08-31'
            ]
        ]);

        Nilai::insert([
            [
                'id_mahasiswa' => 1,
                'kode_mk' => 'TRP303',
                'nama_mk' => 'Pemrogramman Web 1',
                'sks' => 4,
                'grade' => 'A',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id_mahasiswa' => 1,
                'kode_mk' => 'TRP301',
                'nama_mk' => 'Basis Data Lanjut',
                'sks' => 3,
                'grade' => 'A-',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}

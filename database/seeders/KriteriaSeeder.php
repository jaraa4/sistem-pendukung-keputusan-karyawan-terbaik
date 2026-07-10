<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kriterias = [
            ['nama_kriteria' => 'Hadir', 'tipe' => 'benefit', 'bobot' => 0.40],
            ['nama_kriteria' => 'Izin', 'tipe' => 'cost', 'bobot' => 0.15],
            ['nama_kriteria' => 'Sakit', 'tipe' => 'cost', 'bobot' => 0.10],
            ['nama_kriteria' => 'Alfa', 'tipe' => 'cost', 'bobot' => 0.25],
            ['nama_kriteria' => 'Telat', 'tipe' => 'cost', 'bobot' => 0.10],
        ];

        \Illuminate\Support\Facades\DB::table('kriterias')->insert($kriterias);
    }
}

<?php

namespace Database\Seeders;

use App\Models\PeriodePkl;
use Illuminate\Database\Seeder;

class PeriodePklSeeder extends Seeder
{
    public function run(): void
    {
        PeriodePkl::create([
            'nama_periode' => 'PKL 2025/2026 Genap',
            'tanggal_mulai' => '2026-01-05',
            'tanggal_selesai' => '2026-06-27',
            'is_active' => true,
        ]);

        PeriodePkl::create([
            'nama_periode' => 'PKL 2026/2027 Ganjil',
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-19',
            'is_active' => false,
        ]);
    }
}

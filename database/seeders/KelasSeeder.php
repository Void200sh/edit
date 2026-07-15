<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $jurusan = Jurusan::all();

        foreach ($jurusan as $j) {
            for ($tingkat = 10; $tingkat <= 12; $tingkat++) {
                Kelas::create([
                    'nama_kelas' => $j->kode_jurusan . ' ' . $tingkat . ' ' . '1',
                    'jurusan_id' => $j->id,
                    'tingkat' => (string) $tingkat,
                ]);
                Kelas::create([
                    'nama_kelas' => $j->kode_jurusan . ' ' . $tingkat . ' ' . '2',
                    'jurusan_id' => $j->id,
                    'tingkat' => (string) $tingkat,
                ]);
            }
        }
    }
}

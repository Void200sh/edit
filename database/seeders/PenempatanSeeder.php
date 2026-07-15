<?php

namespace Database\Seeders;

use App\Models\Penempatan;
use App\Models\Siswa;
use App\Models\Industri;
use App\Models\Guru;
use App\Models\PeriodePkl;
use App\Models\Pengajuan;
use Illuminate\Database\Seeder;

class PenempatanSeeder extends Seeder
{
    public function run(): void
    {
        $guru = Guru::all();
        $periode = PeriodePkl::where('is_active', true)->first();

        if (!$periode || $guru->isEmpty()) {
            return;
        }

        // Ambil data pengajuan yang disetujui untuk ditempatkan
        $pengajuanDisetujui = Pengajuan::where('status', 'disetujui')->get();

        if ($pengajuanDisetujui->isEmpty()) {
            return;
        }

        foreach ($pengajuanDisetujui as $index => $pengajuan) {
            $siswa = Siswa::find($pengajuan->siswa_id);
            $lowongan = $pengajuan->lowongan;

            if (!$siswa || !$lowongan) {
                continue;
            }

            Penempatan::create([
                'siswa_id' => $siswa->id,
                'industri_id' => $lowongan->industri_id,
                'guru_id' => $guru->get($index % $guru->count())->id,
                'periode_pkl_id' => $periode->id,
                'status' => 'sudah_ditempatkan',
            ]);
        }
    }
}

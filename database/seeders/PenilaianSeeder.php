<?php

namespace Database\Seeders;

use App\Models\Penilaian;
use App\Models\Penempatan;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Industri;
use Illuminate\Database\Seeder;

class PenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $penempatan = Penempatan::where('status', 'sudah_ditempatkan')->get();

        if ($penempatan->isEmpty()) {
            return;
        }

        $catatanPenilaian = [
            'Peserta menunjukkan kinerja yang sangat baik selama PKL. Memiliki inisiatif tinggi dan cepat dalam mempelajari hal baru.',
            'Peserta aktif dan rajin dalam bekerja. Hasil kerja memenuhi standar yang diharapkan perusahaan.',
            'Peserta cukup baik dalam menyelesaikan tugas, namun perlu meningkatkan kemampuan komunikasi dan kerjasama tim.',
            'Peserta memiliki dedikasi dan tanggung jawab yang tinggi terhadap tugas yang diberikan. Disiplin dan tepat waktu.',
            'Peserta menunjukkan perkembangan yang signifikan selama masa PKL. Mampu beradaptasi dengan lingkungan kerja dengan baik.',
            'Peserta memiliki potensi yang bagus, hasil kerja rapi dan sesuai prosedur. Perlu sedikit peningkatan dalam manajemen waktu.',
        ];

        foreach ($penempatan as $index => $p) {
            $siswa = Siswa::find($p->siswa_id);
            $guru = Guru::find($p->guru_id);
            $industri = Industri::find($p->industri_id);

            if (!$siswa || !$guru) continue;

            $nilaiAkhir = rand(75, 95);
            $catatan = $catatanPenilaian[$index % count($catatanPenilaian)];

            Penilaian::create([
                'siswa_id' => $siswa->id,
                'guru_id' => $guru->id,
                'industri_id' => $industri ? $industri->id : null,
                'nilai_akhir' => $nilaiAkhir,
                'catatan' => $catatan,
            ]);
        }
    }
}

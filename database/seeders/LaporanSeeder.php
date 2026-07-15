<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = Siswa::all();

        foreach ($siswa as $index => $siswa) {
            $statuses = ['belum_upload', 'menunggu_review', 'revisi', 'disetujui'];
            $status = $statuses[$index % count($statuses)];

            $catatanGuru = match ($status) {
                'revisi' => 'Laporan perlu direvisi pada bagian BAB 2 dan BAB 3. Tambahkan data pendukung dan sumber referensi yang lebih lengkap.',
                'disetujui' => 'Laporan sudah baik dan lengkap. Disetujui.',
                'menunggu_review' => 'Laporan sedang dalam proses review oleh pembimbing.',
                default => null,
            };

            Laporan::create([
                'siswa_id' => $siswa->id,
                'file_laporan' => $status === 'belum_upload' ? null : 'laporan/' . $siswa->nis . '_laporan_pkl.pdf',
                'status' => $status,
                'catatan_guru' => $catatanGuru,
            ]);
        }
    }
}

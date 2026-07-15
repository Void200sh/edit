<?php

namespace Database\Seeders;

use App\Models\Pengajuan;
use App\Models\Siswa;
use App\Models\Lowongan;
use Illuminate\Database\Seeder;

class PengajuanSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = Siswa::all();
        $lowonganRplWeb = Lowongan::where('posisi', 'Junior Web Developer')->first();
        $lowonganRplMobile = Lowongan::where('posisi', 'Mobile App Developer')->first();
        $lowonganTkjNetwork = Lowongan::where('posisi', 'Network Support Engineer')->first();
        $lowonganMmDesain = Lowongan::where('posisi', 'Desain Grafis (Magang)')->first();
        $lowonganMmVideo = Lowongan::where('posisi', 'Video Editor')->first();
        $lowonganRplFrontend = Lowongan::where('posisi', 'Frontend Developer')->first();
        $lowonganOtkpAdmin = Lowongan::where('posisi', 'Administrasi Perkantoran')->first();
        $lowonganTkjSupport = Lowongan::where('posisi', 'IT Support')->first();
        $lowonganRplQa = Lowongan::where('posisi', 'Quality Assurance (QA) Intern')->first();
        $lowonganAklPembukuan = Lowongan::where('posisi', 'Staff Pembukuan')->first();
        $lowonganOtkpPajak = Lowongan::where('posisi', 'Administrasi Pajak')->first();

        if ($siswa->isEmpty()) {
            return;
        }

        $pengajuanData = [];
        $siswaList = $siswa->values();

        // Siswa 1 (Ahmad) - Mendaftar Web Developer di PT. Teknologi Maju -> disetujui
        if (isset($siswaList[0]) && $lowonganRplWeb) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[0]->id,
                'lowongan_id' => $lowonganRplWeb->id,
                'jalur' => 'sekolah',
                'status' => 'disetujui',
                'catatan_industri' => 'Diterima. Calon peserta memiliki nilai baik di bidang pemrograman web.',
                'tanggal_pengajuan' => '2025-11-15',
            ];
        }

        // Siswa 2 (Siti) - Mendaftar Mobile Developer -> disetujui
        if (isset($siswaList[1]) && $lowonganRplMobile) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[1]->id,
                'lowongan_id' => $lowonganRplMobile->id,
                'jalur' => 'mandiri',
                'status' => 'disetujui',
                'catatan_industri' => 'Diterima. Memiliki portofolio aplikasi mobile yang baik.',
                'tanggal_pengajuan' => '2025-11-20',
            ];
        }

        // Siswa 3 (Budi) - Mendaftar Network Support -> disetujui
        if (isset($siswaList[2]) && $lowonganTkjNetwork) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[2]->id,
                'lowongan_id' => $lowonganTkjNetwork->id,
                'jalur' => 'sekolah',
                'status' => 'disetujui',
                'catatan_industri' => 'Diterima. Memiliki sertifikat jaringan dasar.',
                'tanggal_pengajuan' => '2025-11-18',
            ];
        }

        // Siswa 4 (Dewi) - Mendaftar Desain Grafis -> disetujui
        if (isset($siswaList[3]) && $lowonganMmDesain) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[3]->id,
                'lowongan_id' => $lowonganMmDesain->id,
                'jalur' => 'sekolah',
                'status' => 'disetujui',
                'catatan_industri' => 'Diterima. Portofolio desain sangat menarik dan kreatif.',
                'tanggal_pengajuan' => '2025-11-22',
            ];
        }

        // Siswa 5 (Rudi) - Mendaftar Video Editor -> pending
        if (isset($siswaList[4]) && $lowonganMmVideo) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[4]->id,
                'lowongan_id' => $lowonganMmVideo->id,
                'jalur' => 'mandiri',
                'status' => 'pending',
                'catatan_industri' => null,
                'tanggal_pengajuan' => '2026-01-10',
            ];
        }

        // Siswa 6 (Ani) - Mendaftar Administrasi Perkantoran -> disetujui
        if (isset($siswaList[5]) && $lowonganOtkpAdmin) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[5]->id,
                'lowongan_id' => $lowonganOtkpAdmin->id,
                'jalur' => 'sekolah',
                'status' => 'disetujui',
                'catatan_industri' => 'Diterima. Kemampuan administrasi dan komunikasi sangat baik.',
                'tanggal_pengajuan' => '2025-11-25',
            ];
        }

        // Siswa 7 (Doni) - Mendaftar QA di PT. Fintech Inovasi -> disetujui
        if (isset($siswaList[6]) && $lowonganRplQa) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[6]->id,
                'lowongan_id' => $lowonganRplQa->id,
                'jalur' => 'mandiri',
                'status' => 'disetujui',
                'catatan_industri' => 'Diterima. Memiliki pemahaman tentang siklus pengujian perangkat lunak.',
                'tanggal_pengajuan' => '2025-12-01',
            ];
        }

        // Siswa 8 (Fitri) - Mendaftar Staff Pembukuan -> disetujui
        if (isset($siswaList[7]) && $lowonganAklPembukuan) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[7]->id,
                'lowongan_id' => $lowonganAklPembukuan->id,
                'jalur' => 'sekolah',
                'status' => 'disetujui',
                'catatan_industri' => 'Diterima. Nilai akuntansi sangat memuaskan.',
                'tanggal_pengajuan' => '2025-11-28',
            ];
        }

        // Siswa 1 (Ahmad) - Juga mendaftar Frontend Developer -> ditolak (karena sudah diterima di tempat lain)
        if (isset($siswaList[0]) && $lowonganRplFrontend) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[0]->id,
                'lowongan_id' => $lowonganRplFrontend->id,
                'jalur' => 'mandiri',
                'status' => 'ditolak',
                'catatan_industri' => 'Mohon maaf, lowongan sudah terisi.',
                'tanggal_pengajuan' => '2025-11-16',
            ];
        }

        // Siswa 3 (Budi) - Mendaftar IT Support -> ditolak
        if (isset($siswaList[2]) && $lowonganTkjSupport) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[2]->id,
                'lowongan_id' => $lowonganTkjSupport->id,
                'jalur' => 'mandiri',
                'status' => 'ditolak',
                'catatan_industri' => 'Mohon maaf, kualifikasi belum sesuai dengan kebutuhan perusahaan.',
                'tanggal_pengajuan' => '2025-12-05',
            ];
        }

        // Siswa 4 (Dewi) - Juga mendaftar Administrasi Pajak -> draft
        if (isset($siswaList[3]) && $lowonganOtkpPajak) {
            $pengajuanData[] = [
                'siswa_id' => $siswaList[3]->id,
                'lowongan_id' => $lowonganOtkpPajak->id,
                'jalur' => 'mandiri',
                'status' => 'draft',
                'catatan_industri' => null,
                'tanggal_pengajuan' => null,
            ];
        }

        foreach ($pengajuanData as $data) {
            Pengajuan::create($data);
        }

        // Update kuota_terisi pada lowongan yang sudah memiliki pengajuan disetujui
        $disetujui = Pengajuan::where('status', 'disetujui')->get();
        foreach ($disetujui as $pengajuan) {
            $lowongan = Lowongan::find($pengajuan->lowongan_id);
            if ($lowongan) {
                $lowongan->increment('kuota_terisi');
                if ($lowongan->kuota_terisi >= $lowongan->kuota) {
                    $lowongan->update(['status' => 'full']);
                }
            }
        }
    }
}

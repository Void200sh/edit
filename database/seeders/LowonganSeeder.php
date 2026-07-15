<?php

namespace Database\Seeders;

use App\Models\Lowongan;
use App\Models\Industri;
use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class LowonganSeeder extends Seeder
{
    public function run(): void
    {
        $industri = Industri::all();
        $jurusan = Jurusan::all();

        $jurusanRpl = $jurusan->where('kode_jurusan', 'RPL')->first();
        $jurusanTkj = $jurusan->where('kode_jurusan', 'TKJ')->first();
        $jurusanMm  = $jurusan->where('kode_jurusan', 'MM')->first();
        $jurusanAkl = $jurusan->where('kode_jurusan', 'AKL')->first();
        $jurusanOtkp = $jurusan->where('kode_jurusan', 'OTKP')->first();

        $industri1 = $industri->where('nama_perusahaan', 'PT. Teknologi Maju')->first();
        $industri2 = $industri->where('nama_perusahaan', 'CV. Karya Digital')->first();
        $industri3 = $industri->where('nama_perusahaan', 'PT. Niaga Sentosa')->first();
        $industri4 = $industri->where('nama_perusahaan', 'PT. Fintech Inovasi')->first();
        $industri5 = $industri->where('nama_perusahaan', 'CV. Berkah Abadi')->first();

        $lowonganData = [
            // Lowongan dari PT. Teknologi Maju (IT)
            [
                'industri_id' => $industri1->id,
                'jurusan_id' => $jurusanRpl->id,
                'posisi' => 'Junior Web Developer',
                'deskripsi' => 'Mengembangkan dan memelihara aplikasi web menggunakan Laravel dan React.js. Bekerja dalam tim agile untuk menghasilkan produk berkualitas.',
                'kuota' => 3,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            [
                'industri_id' => $industri1->id,
                'jurusan_id' => $jurusanRpl->id,
                'posisi' => 'Mobile App Developer',
                'deskripsi' => 'Membantu pengembangan aplikasi mobile Android dan iOS menggunakan Flutter. Belajar tentang arsitektur MVVM dan manajemen state.',
                'kuota' => 2,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            [
                'industri_id' => $industri1->id,
                'jurusan_id' => $jurusanTkj->id,
                'posisi' => 'Network Support Engineer',
                'deskripsi' => 'Membantu tim IT dalam instalasi, konfigurasi, dan pemeliharaan jaringan komputer serta infrastruktur server perusahaan.',
                'kuota' => 2,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            // Lowongan dari CV. Karya Digital (Multimedia)
            [
                'industri_id' => $industri2->id,
                'jurusan_id' => $jurusanMm->id,
                'posisi' => 'Desain Grafis (Magang)',
                'deskripsi' => 'Membuat desain untuk konten media sosial, banner website, dan materi promosi menggunakan Adobe Photoshop dan Illustrator.',
                'kuota' => 3,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            [
                'industri_id' => $industri2->id,
                'jurusan_id' => $jurusanMm->id,
                'posisi' => 'Video Editor',
                'deskripsi' => 'Membantu produksi konten video untuk kebutuhan klien, termasuk editing, color grading, dan motion graphics menggunakan Adobe Premiere Pro dan After Effects.',
                'kuota' => 2,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            [
                'industri_id' => $industri2->id,
                'jurusan_id' => $jurusanRpl->id,
                'posisi' => 'Frontend Developer',
                'deskripsi' => 'Mengembangkan tampilan website portofolio company profile menggunakan HTML, CSS, JavaScript, dan framework Bootstrap.',
                'kuota' => 1,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            // Lowongan dari PT. Niaga Sentosa (Perdagangan & Logistik)
            [
                'industri_id' => $industri3->id,
                'jurusan_id' => $jurusanOtkp->id,
                'posisi' => 'Administrasi Perkantoran',
                'deskripsi' => 'Membantu pengelolaan dokumen administrasi, surat menyurat, pengarsipan, dan pelayanan tamu kantor.',
                'kuota' => 3,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            [
                'industri_id' => $industri3->id,
                'jurusan_id' => $jurusanAkl->id,
                'posisi' => 'Staff Akuntansi',
                'deskripsi' => 'Membantu pencatatan transaksi keuangan, rekonsiliasi bank, dan penyusunan laporan keuangan harian.',
                'kuota' => 2,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            [
                'industri_id' => $industri3->id,
                'jurusan_id' => $jurusanTkj->id,
                'posisi' => 'IT Support',
                'deskripsi' => 'Memberikan dukungan teknis kepada pengguna internal, perawatan perangkat keras dan lunak, serta troubleshooting jaringan.',
                'kuota' => 1,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            // Lowongan dari PT. Fintech Inovasi (Fintech)
            [
                'industri_id' => $industri4->id,
                'jurusan_id' => $jurusanRpl->id,
                'posisi' => 'Quality Assurance (QA) Intern',
                'deskripsi' => 'Melakukan pengujian manual dan otomatis pada aplikasi fintech, menulis test case, dan melaporkan bug yang ditemukan.',
                'kuota' => 2,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            [
                'industri_id' => $industri4->id,
                'jurusan_id' => $jurusanTkj->id,
                'posisi' => 'System Administrator',
                'deskripsi' => 'Membantu administrasi server Linux, monitoring sistem, dan backup data infrastruktur perusahaan.',
                'kuota' => 1,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            // Lowongan dari CV. Berkah Abadi (Akuntansi)
            [
                'industri_id' => $industri5->id,
                'jurusan_id' => $jurusanAkl->id,
                'posisi' => 'Staff Pembukuan',
                'deskripsi' => 'Membantu proses pembukuan transaksi harian, input data jurnal, dan persiapan laporan keuangan menggunakan MYOB dan Excel.',
                'kuota' => 3,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
            [
                'industri_id' => $industri5->id,
                'jurusan_id' => $jurusanOtkp->id,
                'posisi' => 'Administrasi Pajak',
                'deskripsi' => 'Membantu pengurusan administrasi perpajakan, pengisian SPT, dan pengarsipan dokumen pajak.',
                'kuota' => 2,
                'kuota_terisi' => 0,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-06-27',
                'status' => 'ready',
            ],
        ];

        foreach ($lowonganData as $data) {
            Lowongan::create($data);
        }
    }
}

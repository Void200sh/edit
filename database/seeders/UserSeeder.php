<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Industri;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ========== ADMIN SEKOLAH ==========
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.test',
            'password' => Hash::make('password'),
            'role' => 'admin_sekolah',
            'is_active' => true,
        ]);

        // ========== GURU ==========
        $guruList = [
            [
                'name' => 'Drs. Ahmad Fauzi, M.Kom.',
                'email' => 'guru1@sekolah.test',
                'nip' => '198001012010011001',
                'nama_lengkap' => 'Drs. Ahmad Fauzi, M.Kom.',
                'jenis_kelamin' => 'L',
                'no_telp' => '081234567890',
            ],
            [
                'name' => 'Siti Nurhaliza, S.Pd., M.Pd.',
                'email' => 'guru2@sekolah.test',
                'nip' => '198502152010012002',
                'nama_lengkap' => 'Siti Nurhaliza, S.Pd., M.Pd.',
                'jenis_kelamin' => 'P',
                'no_telp' => '081234567891',
            ],
            [
                'name' => 'Bambang Supriyadi, S.T., M.T.',
                'email' => 'guru3@sekolah.test',
                'nip' => '199003202010012003',
                'nama_lengkap' => 'Bambang Supriyadi, S.T., M.T.',
                'jenis_kelamin' => 'L',
                'no_telp' => '081234567892',
            ],
        ];

        foreach ($guruList as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'guru',
                'is_active' => true,
            ]);

            Guru::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'nama_lengkap' => $data['nama_lengkap'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'no_telp' => $data['no_telp'],
            ]);
        }

        // ========== SISWA ==========
        $siswaList = [
            [
                'name' => 'Ahmad Siswa',
                'email' => 'siswa1@sekolah.test',
                'nis' => '2024001',
                'nisn' => '0034567891',
                'nama_lengkap' => 'Ahmad Siswa',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Merdeka No. 1, Jakarta Pusat',
                'no_telp' => '081234567893',
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'siswa2@sekolah.test',
                'nis' => '2024002',
                'nisn' => '0034567892',
                'nama_lengkap' => 'Siti Rahma',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Sudirman No. 10, Jakarta Selatan',
                'no_telp' => '081234567894',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'siswa3@sekolah.test',
                'nis' => '2024003',
                'nisn' => '0034567893',
                'nama_lengkap' => 'Budi Santoso',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Gatot Subroto No. 5, Jakarta Selatan',
                'no_telp' => '081234567895',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'siswa4@sekolah.test',
                'nis' => '2024004',
                'nisn' => '0034567894',
                'nama_lengkap' => 'Dewi Lestari',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Thamrin No. 20, Jakarta Pusat',
                'no_telp' => '081234567896',
            ],
            [
                'name' => 'Rudi Hermawan',
                'email' => 'siswa5@sekolah.test',
                'nis' => '2024005',
                'nisn' => '0034567895',
                'nama_lengkap' => 'Rudi Hermawan',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Kuningan No. 15, Jakarta Selatan',
                'no_telp' => '081234567897',
            ],
            [
                'name' => 'Ani Fitriani',
                'email' => 'siswa6@sekolah.test',
                'nis' => '2024006',
                'nisn' => '0034567896',
                'nama_lengkap' => 'Ani Fitriani',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Rasuna Said No. 8, Jakarta Selatan',
                'no_telp' => '081234567898',
            ],
            [
                'name' => 'Doni Prasetyo',
                'email' => 'siswa7@sekolah.test',
                'nis' => '2024007',
                'nisn' => '0034567897',
                'nama_lengkap' => 'Doni Prasetyo',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Diponegoro No. 12, Jakarta Pusat',
                'no_telp' => '081234567899',
            ],
            [
                'name' => 'Fitri Handayani',
                'email' => 'siswa8@sekolah.test',
                'nis' => '2024008',
                'nisn' => '0034567898',
                'nama_lengkap' => 'Fitri Handayani',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Pramuka No. 7, Jakarta Timur',
                'no_telp' => '081234567900',
            ],
        ];

        foreach ($siswaList as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'is_active' => true,
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $data['nis'],
                'nisn' => $data['nisn'],
                'nama_lengkap' => $data['nama_lengkap'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'alamat' => $data['alamat'],
                'no_telp' => $data['no_telp'],
            ]);
        }

        // ========== INDUSTRI ==========
        $industriList = [
            [
                'name' => 'PT. Teknologi Maju',
                'email' => 'industri1@perusahaan.test',
                'nama_perusahaan' => 'PT. Teknologi Maju',
                'bidang_usaha' => 'Teknologi Informasi',
                'alamat' => 'Jl. Jend. Sudirman No. 50, Jakarta Pusat',
                'kontak' => 'HRD - Bapak Andi Pratama',
                'no_telp' => '0211234567',
                'deskripsi' => 'Perusahaan teknologi terkemuka yang bergerak di bidang pengembangan perangkat lunak, aplikasi mobile, dan solusi IT untuk berbagai sektor industri. Telah berpengalaman lebih dari 15 tahun.',
            ],
            [
                'name' => 'CV. Karya Digital',
                'email' => 'industri2@perusahaan.test',
                'nama_perusahaan' => 'CV. Karya Digital',
                'bidang_usaha' => 'Multimedia & Desain',
                'alamat' => 'Jl. Asia Afrika No. 25, Bandung',
                'kontak' => 'HRD - Ibu Rina Marlina',
                'no_telp' => '0229876543',
                'deskripsi' => 'Perusahaan kreatif yang bergerak di bidang desain grafis, animasi 2D/3D, video editing, fotografi, dan produksi konten multimedia untuk kebutuhan branding dan promosi.',
            ],
            [
                'name' => 'PT. Niaga Sentosa',
                'email' => 'industri3@perusahaan.test',
                'nama_perusahaan' => 'PT. Niaga Sentosa',
                'bidang_usaha' => 'Perdagangan & Logistik',
                'alamat' => 'Jl. Pahlawan No. 100, Surabaya',
                'kontak' => 'HRD - Bapak Dwi Cahyono',
                'no_telp' => '0315551234',
                'deskripsi' => 'Perusahaan perdagangan umum dan jasa logistik terpadu dengan jaringan distribusi nasional yang mencakup lebih dari 30 kota di Indonesia.',
            ],
            [
                'name' => 'PT. Fintech Inovasi',
                'email' => 'industri4@perusahaan.test',
                'nama_perusahaan' => 'PT. Fintech Inovasi',
                'bidang_usaha' => 'Teknologi Finansial',
                'alamat' => 'Jl. TB Simatupang No. 10, Jakarta Selatan',
                'kontak' => 'HRD - Ibu Dian Permata',
                'no_telp' => '0215556789',
                'deskripsi' => 'Perusahaan financial technology (fintech) yang menyediakan solusi pembayaran digital, pinjaman online, dan layanan keuangan berbasis teknologi.',
            ],
            [
                'name' => 'CV. Berkah Abadi',
                'email' => 'industri5@perusahaan.test',
                'nama_perusahaan' => 'CV. Berkah Abadi',
                'bidang_usaha' => 'Akuntansi & Perpajakan',
                'alamat' => 'Jl. Raya Bogor No. 55, Depok',
                'kontak' => 'HRD - Bapak Hadi Sutrisno',
                'no_telp' => '0218889999',
                'deskripsi' => 'Kantor jasa akuntansi dan perpajakan yang melayani pembukuan, penyusunan laporan keuangan, dan konsultasi pajak untuk UMKM dan perusahaan menengah.',
            ],
        ];

        foreach ($industriList as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'industri',
                'is_active' => true,
            ]);

            Industri::create([
                'user_id' => $user->id,
                'nama_perusahaan' => $data['nama_perusahaan'],
                'bidang_usaha' => $data['bidang_usaha'],
                'alamat' => $data['alamat'],
                'kontak' => $data['kontak'],
                'no_telp' => $data['no_telp'],
                'deskripsi' => $data['deskripsi'],
            ]);
        }
    }
}

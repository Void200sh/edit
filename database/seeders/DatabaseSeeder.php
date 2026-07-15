<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan seeder berdasarkan dependency:
     * 1. UserSeeder  - membuat user, guru, siswa, industri (tanpa relasi ke tabel lain)
     * 2. JurusanSeeder - membuat data jurusan
     * 3. KelasSeeder  - membuat kelas (membutuhkan jurusan_id)
     * 4. PeriodePklSeeder - membuat periode PKL
     * 5. LowonganSeeder - membuat lowongan (membutuhkan industri & jurusan)
     * 6. PengajuanSeeder - membuat pengajuan (membutuhkan siswa & lowongan)
     * 7. PenempatanSeeder - membuat penempatan (membutuhkan siswa, industri, guru, & periode)
     * 8. JurnalSeeder - membuat jurnal harian (membutuhkan siswa)
     * 9. LaporanSeeder - membuat laporan PKL (membutuhkan siswa)
     * 10. PenilaianSeeder - membuat penilaian (membutuhkan siswa, guru, & industri)
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            JurusanSeeder::class,
            KelasSeeder::class,
            PeriodePklSeeder::class,
            LowonganSeeder::class,
            PengajuanSeeder::class,
            PenempatanSeeder::class,
            JurnalSeeder::class,
            LaporanSeeder::class,
            PenilaianSeeder::class,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $jurusan = [
            ['kode_jurusan' => 'RPL', 'nama_jurusan' => 'Rekayasa Perangkat Lunak', 'deskripsi' => 'Jurusan yang fokus pada pengembangan perangkat lunak dan aplikasi.'],
            ['kode_jurusan' => 'TKJ', 'nama_jurusan' => 'Teknik Komputer dan Jaringan', 'deskripsi' => 'Jurusan yang fokus pada jaringan komputer dan infrastruktur TI.'],
            ['kode_jurusan' => 'MM', 'nama_jurusan' => 'Multimedia', 'deskripsi' => 'Jurusan yang fokus pada desain grafis dan produksi multimedia.'],
            ['kode_jurusan' => 'AKL', 'nama_jurusan' => 'Akuntansi dan Keuangan Lembaga', 'deskripsi' => 'Jurusan yang fokus pada akuntansi dan keuangan.'],
            ['kode_jurusan' => 'OTKP', 'nama_jurusan' => 'Otomatisasi dan Tata Kelola Perkantoran', 'deskripsi' => 'Jurusan yang fokus pada administrasi perkantoran.'],
        ];

        foreach ($jurusan as $data) {
            Jurusan::create($data);
        }
    }
}

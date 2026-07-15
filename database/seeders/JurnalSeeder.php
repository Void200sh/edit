<?php

namespace Database\Seeders;

use App\Models\Jurnal;
use App\Models\Penempatan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JurnalSeeder extends Seeder
{
    public function run(): void
    {
        $penempatan = Penempatan::where('status', 'sudah_ditempatkan')->get();

        if ($penempatan->isEmpty()) {
            return;
        }

        $jurnalEntries = [];
        // Gunakan tanggal tetap sesuai periode PKL yang aktif
        $startDate = Carbon::parse('2026-01-05')->startOfWeek();
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        $aktivitasTemplate = [
            [
                'aktivitas' => 'Melakukan review dan pembelajaran tentang alur kerja perusahaan. Berdiskusi dengan pembimbing lapangan mengenai tugas yang akan dikerjakan.',
                'catatan' => 'Hari pertama terasa menyenangkan, lingkungan kerja sangat mendukung.',
            ],
            [
                'aktivitas' => 'Mengerjakan tugas yang diberikan oleh pembimbing lapangan. Mulai memahami alur kerja dan menggunakan tools yang disediakan perusahaan.',
                'catatan' => 'Ada beberapa kendala teknis namun dapat diatasi dengan bantuan rekan kerja.',
            ],
            [
                'aktivitas' => 'Melanjutkan tugas sebelumnya dan melakukan konsultasi dengan pembimbing terkait progress pengerjaan.',
                'catatan' => 'Pembimbing memberikan masukan yang sangat bermanfaat untuk pengembangan skill.',
            ],
            [
                'aktivitas' => 'Berkolaborasi dengan tim dalam menyelesaikan project. Belajar berkomunikasi dan bekerja sama dalam tim.',
                'catatan' => 'Kerja tim sangat penting dalam menyelesaikan tugas tepat waktu.',
            ],
            [
                'aktivitas' => 'Menyelesaikan tugas mingguan dan mempresentasikan hasil pekerjaan kepada pembimbing. Menerima feedback untuk perbaikan.',
                'catatan' => 'Feedback dari pembimbing sangat membantu untuk meningkatkan kualitas hasil kerja.',
            ],
        ];

        foreach ($penempatan as $p) {
            $siswa = Siswa::find($p->siswa_id);
            if (!$siswa) continue;

            // Buat jurnal untuk 2 minggu pertama PKL (10 hari kerja)
            for ($week = 0; $week < 2; $week++) {
                foreach ($hari as $index => $day) {
                    $tanggal = $startDate->copy()->addWeeks($week)->addDays($index);

                    $template = $aktivitasTemplate[$index % count($aktivitasTemplate)];

                    $jurnalEntries[] = [
                        'siswa_id' => $siswa->id,
                        'tanggal' => $tanggal->format('Y-m-d'),
                        'aktivitas' => $template['aktivitas'],
                        'catatan' => $template['catatan'],
                    ];
                }
            }
        }

        foreach ($jurnalEntries as $data) {
            Jurnal::create($data);
        }
    }
}

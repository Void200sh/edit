<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Industri;
use App\Models\Pengajuan;
use App\Models\Penempatan;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Lowongan;
use App\Models\PeriodePkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalIndustri = Industri::count();
        $totalJurusan = Jurusan::count();
        $totalKelas = Kelas::count();
        $totalLowongan = Lowongan::count();

        $pklAktif = Penempatan::where('status', 'sudah_ditempatkan')->count();
        $pengajuanPending = Pengajuan::where('status', 'pending')->count();
        $pengajuanDitolak = Pengajuan::where('status', 'ditolak')->count();

        // Chart data per bulan
        $bulanArr = Penempatan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $namaBulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartLabels = [];
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = $namaBulan[$i];
            $row = $bulanArr->firstWhere('bulan', $i);
            $chartData[] = $row ? (int) $row->total : 0;
        }

        // Data per jurusan untuk bar chart
        $jurusanArr = DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('jurusan.nama_jurusan', DB::raw('COUNT(*) as total'))
            ->groupBy('jurusan.id', 'jurusan.nama_jurusan')
            ->orderByDesc('total')
            ->get();

        $barLabels = $jurusanArr->pluck('nama_jurusan')->toArray();
        $barData = $jurusanArr->pluck('total')->toArray();

        // Status penyebaran
        $statusPenyebaran = [
            'Sudah Ditempatkan' => Penempatan::where('status', 'sudah_ditempatkan')->count(),
            'Menunggu' => Penempatan::where('status', 'menunggu_penempatan')->count(),
            'Belum Ditempatkan' => Siswa::whereDoesntHave('penempatan')->count(),
        ];

        // Recent activities
        $recentPenempatan = Penempatan::with(['siswa.user', 'industri'])
            ->latest()
            ->take(5)
            ->get();

        $recentPengajuan = Pengajuan::with(['siswa.user', 'lowongan'])
            ->latest()
            ->take(5)
            ->get();

        // Progress data
        $totalSiswaAll = Siswa::count();
        $progressByStatus = [
            'Sudah Ditempatkan' => $totalSiswaAll > 0
                ? round(($statusPenyebaran['Sudah Ditempatkan'] / $totalSiswaAll) * 100)
                : 0,
            'Menunggu' => $totalSiswaAll > 0
                ? round(($statusPenyebaran['Menunggu'] / $totalSiswaAll) * 100)
                : 0,
            'Belum Ditempatkan' => $totalSiswaAll > 0
                ? round(($statusPenyebaran['Belum Ditempatkan'] / $totalSiswaAll) * 100)
                : 0,
        ];

        return view('admin.dashboard.index', compact(
            'totalSiswa', 'totalGuru', 'totalIndustri',
            'totalJurusan', 'totalKelas', 'totalLowongan',
            'pklAktif', 'pengajuanPending',
            'pengajuanDitolak',
            'chartLabels', 'chartData',
            'barLabels', 'barData',
            'statusPenyebaran', 'progressByStatus',
            'recentPenempatan', 'recentPengajuan'
        ));
    }
}

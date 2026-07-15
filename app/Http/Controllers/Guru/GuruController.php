<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Jurnal;
use App\Models\Penempatan;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function dashboard()
    {
        $guru = Auth::user()->guru;

        // Handle jika guru belum punya data profil
        if (!$guru) {
            return view('guru.dashboard.index', [
                'guru' => null,
                'siswaCount' => 0,
                'laporanReviewCount' => 0,
                'jurnalHariIni' => 0,
                'recentJurnal' => collect(),
            ]);
        }

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $siswaCount = $siswaIds->count();

        $laporanReviewCount = Laporan::whereIn('siswa_id', $siswaIds)
            ->where('status', 'menunggu_review')
            ->count();

        $jurnalHariIni = Jurnal::whereIn('siswa_id', $siswaIds)
            ->whereDate('tanggal', today())
            ->count();

        $recentJurnal = Jurnal::whereIn('siswa_id', $siswaIds)
            ->with('siswa.user')
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('guru.dashboard.index', compact(
            'guru', 'siswaCount', 'laporanReviewCount', 'jurnalHariIni', 'recentJurnal'
        ));
    }
}

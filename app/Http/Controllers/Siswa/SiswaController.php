<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $siswa = Auth::user()->siswa;

        // Handle jika profil siswa belum lengkap
        if (!$siswa) {
            return view('siswa.dashboard.index', [
                'siswa' => null,
                'jumlahJurnal' => 0,
                'pengajuanTerbaru' => null,
                'laporanTerbaru' => null,
                'penempatan' => null,
            ]);
        }

        $jumlahJurnal = $siswa->jurnal()->count();

        $pengajuanTerbaru = $siswa->pengajuan()->with('lowongan.industri', 'lowongan.jurusan')->latest()->first();

        $laporanTerbaru = $siswa->laporan()->latest()->first();

        $penempatan = $siswa->penempatan()->with('industri', 'periodePkl')->latest()->first();

        return view('siswa.dashboard.index', compact(
            'siswa',
            'jumlahJurnal',
            'pengajuanTerbaru',
            'laporanTerbaru',
            'penempatan'
        ));
    }
}

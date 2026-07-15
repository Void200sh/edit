<?php

namespace App\Http\Controllers\Industri;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class IndustriController extends Controller
{
    public function dashboard()
    {
        $industri = Auth::user()->industri;

        // Handle jika profil industri belum lengkap
        if (!$industri) {
            return view('industri.dashboard.index', [
                'industri' => null,
                'lowonganCount' => 0,
                'pelamarCount' => 0,
                'kuotaTersedia' => 0,
                'recentPengajuan' => collect(),
            ]);
        }

        $lowonganCount = Lowongan::where('industri_id', $industri->id)->count();

        $lowonganIds = Lowongan::where('industri_id', $industri->id)->pluck('id');

        $pelamarCount = Pengajuan::whereIn('lowongan_id', $lowonganIds)->count();

        $kuotaTersedia = Lowongan::where('industri_id', $industri->id)
            ->get()
            ->sum(fn($l) => $l->kuota - $l->kuota_terisi);

        $recentPengajuan = Pengajuan::whereIn('lowongan_id', $lowonganIds)
            ->with('siswa.user', 'lowongan')
            ->latest()
            ->take(5)
            ->get();

        return view('industri.dashboard.index', compact(
            'industri', 'lowonganCount', 'pelamarCount', 'kuotaTersedia', 'recentPengajuan'
        ));
    }
}

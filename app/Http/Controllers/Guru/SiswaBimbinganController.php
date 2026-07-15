<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class SiswaBimbinganController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            return redirect()->route('guru.dashboard')
                ->with('error', 'Data guru belum lengkap. Silakan hubungi admin.');
        }

        $siswa = Siswa::whereHas('penempatan', function ($q) use ($guru) {
            $q->where('guru_id', $guru->id);
        })->with('kelas.jurusan', 'penempatan.industri')->paginate(10);

        return view('guru.siswa.index', compact('siswa'));
    }

    public function show($id)
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            return redirect()->route('guru.siswa.index')
                ->with('error', 'Data guru belum lengkap. Silakan hubungi admin.');
        }

        $siswa = Siswa::whereHas('penempatan', function ($q) use ($guru) {
            $q->where('guru_id', $guru->id);
        })->with([
            'kelas.jurusan',
            'jurnal' => fn($q) => $q->latest('tanggal'),
            'laporan' => fn($q) => $q->latest(),
            'penempatan.industri',
            'penilaian',
        ])->findOrFail($id);

        return view('guru.siswa.show', compact('siswa'));
    }
}

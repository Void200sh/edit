<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $pengajuan = $siswa->pengajuan()
            ->with('lowongan.industri', 'lowongan.jurusan')
            ->latest()
            ->get();

        return view('siswa.pengajuan.index', compact('pengajuan'));
    }

    public function create()
    {
        $lowongan = Lowongan::with('industri', 'jurusan')
            ->where('status', 'ready')
            ->whereRaw('kuota_terisi < kuota')
            ->get();

        return view('siswa.pengajuan.create', compact('lowongan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lowongan_id' => 'required|exists:lowongan,id',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,docx,jpg,png|max:20480',
        ]);

        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $lowongan = Lowongan::where('status', 'ready')
            ->whereRaw('kuota_terisi < kuota')
            ->findOrFail($request->lowongan_id);

        $dokumen = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $dokumen = $request->file('dokumen_pendukung')->store('pengajuan', 'public');
        }

        Pengajuan::create([
            'siswa_id' => $siswa->id,
            'lowongan_id' => $lowongan->id,
            'jalur' => 'mandiri',
            'status' => 'pending',
            'dokumen_pendukung' => $dokumen,
            'tanggal_pengajuan' => now(),
        ]);

        $lowongan->increment('kuota_terisi');

        return redirect()->route('siswa.pengajuan.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function show($id)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $pengajuan = $siswa->pengajuan()
            ->with('lowongan.industri', 'lowongan.jurusan')
            ->findOrFail($id);

        return view('siswa.pengajuan.show', compact('pengajuan'));
    }
}

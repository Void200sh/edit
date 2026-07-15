<?php

namespace App\Http\Controllers\Industri;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanIndustriController extends Controller
{
    public function index()
    {
        $industri = Auth::user()->industri;

        $lowonganIds = $industri->lowongan()->pluck('id');

        $pengajuan = Pengajuan::whereIn('lowongan_id', $lowonganIds)
            ->with('siswa', 'lowongan.jurusan')
            ->latest()
            ->paginate(15);

        return view('industri.pengajuan.index', compact('pengajuan'));
    }

    public function show($id)
    {
        $industri = Auth::user()->industri;

        $lowonganIds = $industri->lowongan()->pluck('id');

        $pengajuan = Pengajuan::whereIn('lowongan_id', $lowonganIds)
            ->with('siswa', 'lowongan.jurusan', 'lowongan.industri')
            ->findOrFail($id);

        return view('industri.pengajuan.show', compact('pengajuan'));
    }

    public function approve($id)
    {
        $industri = Auth::user()->industri;

        $lowonganIds = $industri->lowongan()->pluck('id');

        $pengajuan = Pengajuan::whereIn('lowongan_id', $lowonganIds)
            ->with('lowongan')
            ->findOrFail($id);

        $pengajuan->update(['status' => 'disetujui']);

        Penempatan::firstOrCreate(
            ['siswa_id' => $pengajuan->siswa_id],
            [
                'industri_id' => $industri->id,
                'status' => 'sudah_ditempatkan',
            ]
        );

        return redirect()->route('industri.pengajuan.index')->with('success', 'Pengajuan disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_industri' => 'required|string',
        ]);

        $industri = Auth::user()->industri;

        $lowonganIds = $industri->lowongan()->pluck('id');

        $pengajuan = Pengajuan::whereIn('lowongan_id', $lowonganIds)->findOrFail($id);

        $pengajuan->update([
            'status' => 'ditolak',
            'catatan_industri' => $request->catatan_industri,
        ]);

        return redirect()->route('industri.pengajuan.index')->with('success', 'Pengajuan ditolak.');
    }
}

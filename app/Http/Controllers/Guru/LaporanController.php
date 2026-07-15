<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $laporan = Laporan::whereIn('siswa_id', $siswaIds)
            ->with('siswa.user', 'siswa.kelas')
            ->latest()
            ->paginate(10);

        return view('guru.laporan.index', compact('laporan'));
    }

    public function show($id)
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $laporan = Laporan::whereIn('siswa_id', $siswaIds)
            ->with('siswa.user', 'siswa.kelas')
            ->findOrFail($id);

        return view('guru.laporan.show', compact('laporan'));
    }

    public function revisi(Request $request, $id)
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $laporan = Laporan::whereIn('siswa_id', $siswaIds)->findOrFail($id);

        $laporan->update([
            'status' => 'revisi',
            'catatan_guru' => $request->catatan_guru,
        ]);

        return redirect()->route('guru.laporan.index')->with('success', 'Laporan direvisi.');
    }

    public function setujui($id)
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $laporan = Laporan::whereIn('siswa_id', $siswaIds)->findOrFail($id);

        $laporan->update(['status' => 'disetujui']);

        return redirect()->route('guru.laporan.index')->with('success', 'Laporan disetujui.');
    }

    public function download($id)
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $laporan = Laporan::whereIn('siswa_id', $siswaIds)->findOrFail($id);

        if (!$laporan->file_laporan || !Storage::disk('public')->exists($laporan->file_laporan)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($laporan->file_laporan);
    }
}

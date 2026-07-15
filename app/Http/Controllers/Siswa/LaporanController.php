<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $laporan = $siswa->laporan()->latest()->first();

        return view('siswa.laporan.index', compact('laporan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_laporan' => 'required|file|mimes:pdf,docx|max:20480',
        ]);

        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $file = $request->file('file_laporan')->store('laporan', 'public');

        $laporan = $siswa->laporan()->first();

        if ($laporan) {
            if ($laporan->file_laporan) {
                Storage::disk('public')->delete($laporan->file_laporan);
            }
            $laporan->update([
                'file_laporan' => $file,
                'status' => 'menunggu_review',
            ]);
        } else {
            Laporan::create([
                'siswa_id' => $siswa->id,
                'file_laporan' => $file,
                'status' => 'menunggu_review',
            ]);
        }

        return redirect()->route('siswa.laporan.index')->with('success', 'Laporan berhasil diupload.');
    }

    public function download($id)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $laporan = $siswa->laporan()->findOrFail($id);

        if (!$laporan->file_laporan || !Storage::disk('public')->exists($laporan->file_laporan)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($laporan->file_laporan);
    }
}

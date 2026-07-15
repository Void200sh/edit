<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JurnalController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $jurnal = $siswa->jurnal()->latest('tanggal')->paginate(15);

        return view('siswa.jurnal.index', compact('jurnal')); 
    }

    public function create()
    {
        return view('siswa.jurnal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'aktivitas' => 'required|string',
            'dokumentasi' => 'nullable|file|max:20480|mimes:jpg,png,jpeg',
            'catatan' => 'nullable|string',
        ]);

        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $dokumentasi = null;
        if ($request->hasFile('dokumentasi')) {
            $dokumentasi = $request->file('dokumentasi')->store('jurnal', 'public');
        }

        Jurnal::create([
            'siswa_id' => $siswa->id,
            'tanggal' => $request->tanggal,
            'aktivitas' => $request->aktivitas,
            'dokumentasi' => $dokumentasi,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('siswa.jurnal.index')->with('success', 'Jurnal berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $jurnal = $siswa->jurnal()->findOrFail($id);

        return view('siswa.jurnal.edit', compact('jurnal'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'aktivitas' => 'required|string',
            'dokumentasi' => 'nullable|file|max:20480|mimes:jpg,png,jpeg',
            'catatan' => 'nullable|string',
        ]);

        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $jurnal = $siswa->jurnal()->findOrFail($id);

        $data = [
            'tanggal' => $request->tanggal,
            'aktivitas' => $request->aktivitas,
            'catatan' => $request->catatan,
        ];

        if ($request->hasFile('dokumentasi')) {
            if ($jurnal->dokumentasi) {
                Storage::disk('public')->delete($jurnal->dokumentasi);
            }
            $data['dokumentasi'] = $request->file('dokumentasi')->store('jurnal', 'public');
        }

        $jurnal->update($data);

        return redirect()->route('siswa.jurnal.index')->with('success', 'Jurnal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi admin.');
        }

        $jurnal = $siswa->jurnal()->findOrFail($id);

        if ($jurnal->dokumentasi) {
            Storage::disk('public')->delete($jurnal->dokumentasi);
        }

        $jurnal->delete();

        return redirect()->route('siswa.jurnal.index')->with('success', 'Jurnal berhasil dihapus.');
    }
}

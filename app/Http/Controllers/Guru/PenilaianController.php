<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $siswaList = Siswa::whereIn('id', $siswaIds)
            ->with('penilaian')
            ->get();

        return view('guru.penilaian.index', compact('siswaList'));
    }

    public function create($siswa_id)
    {
        $guru = Auth::user()->guru;

        $siswa = Siswa::whereHas('penempatan', function ($q) use ($guru) {
            $q->where('guru_id', $guru->id);
        })->findOrFail($siswa_id);

        return view('guru.penilaian.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string',
        ]);

        $guru = Auth::user()->guru;

        $siswa = Siswa::whereHas('penempatan', function ($q) use ($guru) {
            $q->where('guru_id', $guru->id);
        })->findOrFail($request->siswa_id);

        Penilaian::create([
            'siswa_id' => $siswa->id,
            'guru_id' => $guru->id,
            'nilai_akhir' => $request->nilai_akhir,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('guru.penilaian.index')->with('success', 'Penilaian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $guru = Auth::user()->guru;

        $penilaian = Penilaian::whereHas('siswa.penempatan', function ($q) use ($guru) {
            $q->where('guru_id', $guru->id);
        })->with('siswa')->findOrFail($id);

        return view('guru.penilaian.edit', compact('penilaian'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai_akhir' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string',
        ]);

        $guru = Auth::user()->guru;

        $penilaian = Penilaian::whereHas('siswa.penempatan', function ($q) use ($guru) {
            $q->where('guru_id', $guru->id);
        })->findOrFail($id);

        $penilaian->update([
            'nilai_akhir' => $request->nilai_akhir,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('guru.penilaian.index')->with('success', 'Penilaian berhasil diperbarui.');
    }
}

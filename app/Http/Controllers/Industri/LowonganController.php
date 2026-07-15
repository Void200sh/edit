<?php

namespace App\Http\Controllers\Industri;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LowonganController extends Controller
{
    public function index()
    {
        $industri = Auth::user()->industri;

        $lowongan = Lowongan::where('industri_id', $industri->id)
            ->with('jurusan')
            ->latest()
            ->paginate(10);

        return view('industri.lowongan.index', compact('lowongan'));
    }

    public function create()
    {
        $jurusanList = Jurusan::all();

        return view('industri.lowongan.create', compact('jurusanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jurusan_id' => 'required|exists:jurusan,id',
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:1',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $industri = Auth::user()->industri;

        Lowongan::create([
            'industri_id' => $industri->id,
            'jurusan_id' => $request->jurusan_id,
            'posisi' => $request->posisi,
            'deskripsi' => $request->deskripsi,
            'kuota' => $request->kuota,
            'kuota_terisi' => 0,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect()->route('industri.lowongan.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $industri = Auth::user()->industri;

        $lowongan = Lowongan::where('industri_id', $industri->id)
            ->with('jurusan')
            ->findOrFail($id);

        $jurusanList = Jurusan::all();

        return view('industri.lowongan.edit', compact('lowongan', 'jurusanList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jurusan_id' => 'required|exists:jurusan,id',
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:1',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $industri = Auth::user()->industri;

        $lowongan = Lowongan::where('industri_id', $industri->id)->findOrFail($id);

        $lowongan->update($request->only([
            'jurusan_id',
            'posisi',
            'deskripsi',
            'kuota',
            'tanggal_mulai',
            'tanggal_selesai',
        ]));

        return redirect()->route('industri.lowongan.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $industri = Auth::user()->industri;

        $lowongan = Lowongan::where('industri_id', $industri->id)->findOrFail($id);

        if ($lowongan->pengajuan()->exists()) {
            return redirect()->back()->with('error', 'Lowongan tidak dapat dihapus karena sudah memiliki pengajuan.');
        }

        $lowongan->delete();

        return redirect()->route('industri.lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }
}

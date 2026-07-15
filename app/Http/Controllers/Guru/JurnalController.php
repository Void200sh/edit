<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurnalController extends Controller
{
    public function index(Request $request)
    {
        $guru = Auth::user()->guru;

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $jurnal = Jurnal::whereIn('siswa_id', $siswaIds)
            ->with('siswa')
            ->when($request->siswa_id, fn($q, $id) => $q->where('siswa_id', $id))
            ->latest('tanggal')
            ->paginate(15);

        $siswaList = Penempatan::where('guru_id', $guru->id)
            ->with('siswa')
            ->get()
            ->pluck('siswa');

        return view('guru.jurnal.index', compact('jurnal', 'siswaList'));
    }

    public function show($id)
    {
        $guru = Auth::user()->guru;

        $siswaIds = Penempatan::where('guru_id', $guru->id)->pluck('siswa_id');

        $jurnal = Jurnal::whereIn('siswa_id', $siswaIds)
            ->with('siswa')
            ->findOrFail($id);

        return view('guru.jurnal.show', compact('jurnal'));
    }
}

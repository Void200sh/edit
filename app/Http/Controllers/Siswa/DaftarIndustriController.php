<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class DaftarIndustriController extends Controller
{
    public function index(Request $request)
    {
        $jurusanList = Jurusan::all();

        $lowongan = Lowongan::with('industri', 'jurusan')
            ->where('status', 'ready')
            ->when($request->jurusan_id, fn($q, $id) => $q->where('jurusan_id', $id))
            ->get()
            ->groupBy(fn($item) => $item->industri->nama_perusahaan);

        return view('siswa.industri.index', compact('lowongan', 'jurusanList'));
    }
}

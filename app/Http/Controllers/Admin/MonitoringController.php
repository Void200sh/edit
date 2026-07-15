<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penempatan;
use App\Models\Jurusan;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $query = Penempatan::with([
            'siswa.user',
            'siswa.kelas.jurusan',
            'industri.user',
            'guru.user',
            'periodePkl',
        ]);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($jurusanId = $request->input('jurusan_id')) {
            $query->whereHas('siswa.kelas', function ($q) use ($jurusanId) {
                $q->where('jurusan_id', $jurusanId);
            });
        }

        if ($kelasId = $request->input('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        if ($search = $request->input('search')) {
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $penempatan = $query->latest()->paginate(10);
        $jurusanList = Jurusan::all();
        $kelasList = Kelas::with('jurusan')->get();

        return view('admin.monitoring.index', compact(
            'penempatan', 'jurusanList', 'kelasList'
        ));
    }
}

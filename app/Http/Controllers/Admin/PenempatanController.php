<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penempatan;
use App\Models\Siswa;
use App\Models\Industri;
use App\Models\Guru;
use App\Models\PeriodePkl;
use Illuminate\Http\Request;

class PenempatanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penempatan::with(['siswa.user', 'industri.user', 'guru.user', 'periodePkl']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $penempatan = $query->latest()->paginate(10);

        return view('admin.penempatan.index', compact('penempatan'));
    }

    public function create()
    {
        $siswa = Siswa::whereDoesntHave('penempatan', function ($q) {
            $q->whereIn('status', ['sudah_ditempatkan', 'menunggu_penempatan']);
        })->with('user', 'kelas.jurusan')->get();

        $industri = Industri::with('user')->get();
        $guru = Guru::with('user')->get();
        $periode = PeriodePkl::all();

        return view('admin.penempatan.create', compact('siswa', 'industri', 'guru', 'periode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'industri_id' => 'required|exists:industri,id',
            'guru_id' => 'required|exists:guru,id',
            'periode_pkl_id' => 'required|exists:periode_pkl,id',
        ]);

        $exists = Penempatan::where('siswa_id', $request->siswa_id)
            ->whereIn('status', ['sudah_ditempatkan', 'menunggu_penempatan'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Siswa sudah memiliki penempatan aktif.')
                ->withInput();
        }

        Penempatan::create([
            'siswa_id' => $request->siswa_id,
            'industri_id' => $request->industri_id,
            'guru_id' => $request->guru_id,
            'periode_pkl_id' => $request->periode_pkl_id,
            'status' => 'sudah_ditempatkan',
        ]);

        return redirect()->route('admin.penempatan.index')
            ->with('success', 'Penempatan PKL berhasil ditambahkan.');
    }

    public function show(Penempatan $penempatan)
    {
        $penempatan->load(['siswa.user', 'siswa.kelas.jurusan', 'industri.user', 'guru.user', 'periodePkl']);
        return view('admin.penempatan.show', compact('penempatan'));
    }

    public function edit(Penempatan $penempatan)
    {
        $industri = Industri::with('user')->get();
        $guru = Guru::with('user')->get();
        $periode = PeriodePkl::all();

        return view('admin.penempatan.edit', compact('penempatan', 'industri', 'guru', 'periode'));
    }

    public function update(Request $request, Penempatan $penempatan)
    {
        $request->validate([
            'industri_id' => 'required|exists:industri,id',
            'guru_id' => 'required|exists:guru,id',
            'periode_pkl_id' => 'required|exists:periode_pkl,id',
            'status' => 'nullable|string|in:sudah_ditempatkan,menunggu_penempatan,selesai,dibatalkan',
        ]);

        $data = $request->only(['industri_id', 'guru_id', 'periode_pkl_id']);

        if ($request->filled('status')) {
            $data['status'] = $request->status;
        }

        $penempatan->update($data);

        return redirect()->route('admin.penempatan.index')
            ->with('success', 'Penempatan PKL berhasil diperbarui.');
    }

    public function destroy(Penempatan $penempatan)
    {
        $penempatan->delete();

        return redirect()->route('admin.penempatan.index')
            ->with('success', 'Penempatan PKL berhasil dihapus.');
    }
}

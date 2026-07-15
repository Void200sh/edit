<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodePkl;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $periode = PeriodePkl::latest()->paginate(10);
        return view('admin.periode.index', compact('periode'));
    }

    public function create()
    {
        return view('admin.periode.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->only(['nama_periode', 'tanggal_mulai', 'tanggal_selesai']);
        $data['is_active'] = $request->boolean('is_active');

        PeriodePkl::create($data);

        return redirect()->route('admin.periode.index')
            ->with('success', 'Periode PKL berhasil ditambahkan.');
    }

    public function show(PeriodePkl $periode)
    {
        $periode->load('penempatan.siswa', 'penempatan.industri');
        return view('admin.periode.show', compact('periode'));
    }

    public function edit(PeriodePkl $periode)
    {
        return view('admin.periode.edit', compact('periode'));
    }

    public function update(Request $request, PeriodePkl $periode)
    {
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->only(['nama_periode', 'tanggal_mulai', 'tanggal_selesai']);
        $data['is_active'] = $request->boolean('is_active');

        $periode->update($data);

        return redirect()->route('admin.periode.index')
            ->with('success', 'Periode PKL berhasil diperbarui.');
    }

    public function destroy(PeriodePkl $periode)
    {
        if ($periode->penempatan()->exists()) {
            return redirect()->back()->with('error', 'Periode tidak dapat dihapus karena masih memiliki penempatan.');
        }

        $periode->delete();

        return redirect()->route('admin.periode.index')
            ->with('success', 'Periode PKL berhasil dihapus.');
    }
}

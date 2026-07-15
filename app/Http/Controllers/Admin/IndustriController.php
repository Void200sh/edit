<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industri;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class IndustriController extends Controller
{
    public function index(Request $request)
    {
        $query = Industri::with('user');

        if ($search = $request->input('search')) {
            $query->where('nama_perusahaan', 'like', "%{$search}%");
        }

        $industri = $query->latest()->paginate(10);

        return view('admin.industri.index', compact('industri'));
    }

    public function create()
    {
        return view('admin.industri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'nama_perusahaan' => 'required|string|max:255',
            'bidang_usaha' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'industri',
                'is_active' => true,
            ]);

            $data = $request->only([
                'nama_perusahaan', 'bidang_usaha', 'alamat',
                'kontak', 'no_telp', 'deskripsi',
            ]);

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('foto/industri', 'public');
            }

            $user->industri()->create($data);

            DB::commit();

            return redirect()->route('admin.industri.index')
                ->with('success', 'Data industri berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Industri $industri)
    {
        $industri->load(['user', 'lowongan', 'penempatan.siswa']);
        return view('admin.industri.show', compact('industri'));
    }

    public function edit(Industri $industri)
    {
        return view('admin.industri.edit', compact('industri'));
    }

    public function update(Request $request, Industri $industri)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $industri->user_id,
            'nama_perusahaan' => 'required|string|max:255',
            'bidang_usaha' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $industri->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $data = $request->only([
                'nama_perusahaan', 'bidang_usaha', 'alamat',
                'kontak', 'no_telp', 'deskripsi',
            ]);

            if ($request->hasFile('foto')) {
                if ($industri->foto) {
                    Storage::disk('public')->delete($industri->foto);
                }
                $data['foto'] = $request->file('foto')->store('foto/industri', 'public');
            }

            $industri->update($data);

            DB::commit();

            return redirect()->route('admin.industri.index')
                ->with('success', 'Data industri berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Industri $industri)
    {
        try {
            DB::beginTransaction();

            if ($industri->foto) {
                Storage::disk('public')->delete($industri->foto);
            }

            $industri->user()->delete();
            $industri->delete();

            DB::commit();

            return redirect()->route('admin.industri.index')
                ->with('success', 'Data industri berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}

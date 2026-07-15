<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::with('user');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        $guru = $query->latest()->paginate(10);

        return view('admin.guru.index', compact('guru'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'nip' => 'required|string|unique:guru,nip',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'no_telp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'guru',
                'is_active' => true,
            ]);

            $data = $request->only([
                'nip', 'nama_lengkap', 'jenis_kelamin', 'no_telp',
            ]);

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('foto/guru', 'public');
            }

            $user->guru()->create($data);

            DB::commit();

            return redirect()->route('admin.guru.index')
                ->with('success', 'Data guru berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Guru $guru)
    {
        $guru->load(['user', 'penempatan.siswa', 'penempatan.industri']);
        return view('admin.guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $guru->user_id,
            'nip' => 'required|string|unique:guru,nip,' . $guru->id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'no_telp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $guru->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $data = $request->only([
                'nip', 'nama_lengkap', 'jenis_kelamin', 'no_telp',
            ]);

            if ($request->hasFile('foto')) {
                if ($guru->foto) {
                    Storage::disk('public')->delete($guru->foto);
                }
                $data['foto'] = $request->file('foto')->store('foto/guru', 'public');
            }

            $guru->update($data);

            DB::commit();

            return redirect()->route('admin.guru.index')
                ->with('success', 'Data guru berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Guru $guru)
    {
        try {
            DB::beginTransaction();

            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }

            $guru->user()->delete();
            $guru->delete();

            DB::commit();

            return redirect()->route('admin.guru.index')
                ->with('success', 'Data guru berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}

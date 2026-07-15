<?php

namespace App\Http\Controllers\Industri;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function show()
    {
        $industri = Auth::user()->industri;

        return view('industri.profil.show', compact('industri'));
    }

    public function edit()
    {
        $industri = Auth::user()->industri;

        return view('industri.profil.edit', compact('industri'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'bidang_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'nullable|string|max:255',
            'no_telp' => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
        ]);

        $industri = Auth::user()->industri;

        $industri->update($request->only([
            'nama_perusahaan',
            'bidang_usaha',
            'alamat',
            'kontak',
            'no_telp',
            'deskripsi',
        ]));

        return redirect()->route('industri.profil')->with('success', 'Profil berhasil diperbarui.');
    }
}

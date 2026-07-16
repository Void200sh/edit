<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ActivityLogHelper;
use App\Http\Controllers\Controller;
use App\Models\Industri;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:siswa,industri',
            'nis' => 'exclude_if:role,industri|required|string|max:30|unique:siswa,nis',
        ], [
            'nis.required' => 'NIS wajib diisi untuk pendaftaran siswa.',
            'nis.unique' => 'NIS sudah terdaftar.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Buat profil sesuai role
        if ($request->role === 'siswa') {
            Siswa::create([
                'user_id' => $user->id,
                'nis' => $request->nis,
                'nama_lengkap' => $request->name,
            ]);
        } elseif ($request->role === 'industri') {
            Industri::create([
                'user_id' => $user->id,
                'nama_perusahaan' => $request->name,
            ]);
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login dengan akun yang baru dibuat.');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if user is active
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda telah dinonaktifkan.'])->onlyInput('email');
            }

            // Check if email is verified (skip for admin/guru)
            if (!$user->hasVerifiedEmail() && !in_array($user->role, ['admin_sekolah', 'guru'])) {
                Auth::logout();

                if ($user->role === 'industri') {
                    // Check if industry is pending approval
                    $industri = $user->industri;
                    if ($industri && $industri->isPending()) {
                        return redirect()->route('industri.pending')
                            ->with('warning', 'Pendaftaran Anda masih menunggu persetujuan admin.');
                    }
                }

                return redirect()->route('verification.notice')
                    ->with('warning', 'Silakan verifikasi email Anda terlebih dahulu.')
                    ->with('email', $user->email);
            }

            // Check industry rejected status
            if ($user->role === 'industri') {
                $industri = $user->industri;
                if ($industri && $industri->isRejected()) {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Pendaftaran industri Anda ditolak. Alasan: ' . ($industri->rejected_reason ?? 'Silakan hubungi admin.')
                    ])->onlyInput('email');
                }
            }

            return redirect()->intended(route($user->dashboard_route));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showChangePasswordForm()
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}

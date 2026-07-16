<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ActivityLogHelper;
use App\Http\Controllers\Controller;
use App\Mail\StudentVerificationMail;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class StudentRegisterController extends Controller
{
    public function showForm()
    {
        $kelasList = Kelas::with('jurusan')->orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('auth.register-student', compact('kelasList'));
    }

    public function register(Request $request)
    {
        // Rate limiting: max 3 attempts per 60 minutes
        $key = 'register-student:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan. Silakan coba lagi dalam ' . ceil($seconds / 60) . ' menit.',
            ])->withInput();
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'nis' => 'required|string|max:30|unique:siswa,nis',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'kelas_id' => 'required|exists:kelas,id',
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak valid.',
        ]);

        // reCAPTCHA validation
        if (config('captcha.enabled', true)) {
            $request->validate([
                'g-recaptcha-response' => 'required|captcha',
            ], [
                'g-recaptcha-response.required' => 'Harap verifikasi bahwa Anda bukan robot.',
                'g-recaptcha-response.captcha' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
            ]);
        }

        RateLimiter::hit($key, 3600);

        try {
            DB::beginTransaction();

            $token = Str::random(60);

            // Create user with inactive status
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'siswa',
                'is_active' => true,
                'status' => 'inactive',
                'email_verified_at' => null,
                'verification_token' => $token,
                'verification_token_expires_at' => now()->addHours(24),
            ]);

            // Create siswa profile
            Siswa::create([
                'user_id' => $user->id,
                'nis' => $request->nis,
                'nama_lengkap' => $request->nama_lengkap,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_telp' => $request->no_telp,
                'kelas_id' => $request->kelas_id,
            ]);

            // Log activity
            ActivityLogHelper::registerStudent($user->id, $user->email, $request->nis);

            DB::commit();

            // Send verification email via STUDENT mailer (pixelest98@gmail.com)
            $verificationUrl = route('verification.verify', $token);
            Mail::mailer('siswa')->to($user->email)->send(new StudentVerificationMail($user, $verificationUrl));

            return redirect()->route('verification.notice')
                ->with('success', 'Pendaftaran berhasil! Silakan cek email Anda untuk verifikasi.')
                ->with('email', $user->email);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['email' => 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.'])
                ->withInput();
        }
    }
}

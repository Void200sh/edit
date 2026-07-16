<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ActivityLogHelper;
use App\Http\Controllers\Controller;
use App\Mail\IndustryApprovedMail;
use App\Mail\StudentVerificationMail;
use App\Models\Industri;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class VerifyEmailController extends Controller
{
    public function notice()
    {
        if (auth()->check() && auth()->user()->hasVerifiedEmail()) {
            $user = auth()->user();
            return redirect()->route($user->dashboard_route);
        }

        return view('auth.verify-email');
    }

    public function verify(Request $request, $token)
    {
        $user = User::where('verification_token', $token)
            ->whereNull('email_verified_at')
            ->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Link verifikasi tidak valid atau sudah digunakan.');
        }

        // Check if token expired
        if ($user->verification_token_expires_at && now()->gt($user->verification_token_expires_at)) {
            return view('auth.verify-email-expired', ['user' => $user]);
        }

        // Mark email as verified
        $user->markEmailAsVerified();

        // Update user status to active
        $user->update(['status' => 'active']);

        // Log activity
        ActivityLogHelper::emailVerified($user->id, $user->email);

        // For industry users, don't log them in yet (need admin approval)
        if ($user->role === 'industri') {
            return redirect()->route('industri.pending')
                ->with('success', 'Email berhasil diverifikasi! Silakan tunggu persetujuan admin.');
        }

        // For students, log them in
        Auth::login($user);

        return redirect()->route($user->dashboard_route)
            ->with('success', 'Email berhasil diverifikasi! Selamat datang di ' . config('app.name') . '.');
    }

    public function resend(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Rate limiting: 1 resend per 60 seconds
        $key = 'resend-verification:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => 'Silakan tunggu ' . $seconds . ' detik sebelum mengirim ulang.',
            ]);
        }

        RateLimiter::hit($key, 60);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->with('success', 'Email sudah terverifikasi. Silakan login.');
        }

        // Generate new token
        $token = Str::random(60);
        $user->update([
            'verification_token' => $token,
            'verification_token_expires_at' => now()->addHours(24),
        ]);

        // Send verification email via STUDENT mailer (pixelest98@gmail.com)
        $verificationUrl = route('verification.verify', $token);
        Mail::mailer('siswa')->to($user->email)->send(new StudentVerificationMail($user, $verificationUrl));

        return back()->with('success', 'Link verifikasi telah dikirim ulang ke email Anda.');
    }

    public function expired()
    {
        return view('auth.verify-email-expired');
    }
}

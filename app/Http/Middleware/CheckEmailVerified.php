<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEmailVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->hasVerifiedEmail()) {
            // For industry, redirect to pending page
            if ($user->role === 'industri') {
                return redirect()->route('industri.pending');
            }

            // For students, redirect to verification notice
            if ($user->role === 'siswa') {
                return redirect()->route('verification.notice');
            }

            // For other roles, redirect to verification notice
            return redirect()->route('verification.notice');
        }

        return $next($request);
    }
}

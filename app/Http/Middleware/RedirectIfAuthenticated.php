<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                return match ($user->role) {
                    'admin_sekolah' => redirect()->route('admin.dashboard'),
                    'guru' => redirect()->route('guru.dashboard'),
                    'siswa' => redirect()->route('siswa.dashboard'),
                    'industri' => redirect()->route('industri.dashboard'),
                    default => redirect('/'),
                };
            }
        }

        return $next($request);
    }
}

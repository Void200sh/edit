<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIndustryStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'industri') {
            $industri = $user->industri;

            if (!$industri) {
                abort(404, 'Data industri tidak ditemukan.');
            }

            if ($industri->isPending()) {
                return redirect()->route('industri.pending');
            }

            if ($industri->isRejected()) {
                auth()->logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Pendaftaran industri Anda ditolak. Silakan hubungi admin.']);
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIndustryOnboarding
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'industri') {
            $industri = $user->industri;

            if ($industri && $industri->isActive() && !$industri->isOnboardingComplete()) {
                return redirect()->route('industri.onboarding');
            }
        }

        return $next($request);
    }
}

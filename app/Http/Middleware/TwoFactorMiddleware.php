<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Appliquer 2FA uniquement pour les admins
        if ($user && $user->role === 'admin') {
            if (!$user->two_factor_verified) {
                // Éviter la boucle de redirection
                if (!$request->routeIs('2fa.*')) {
                    return redirect()->route('2fa.send');
                }
            }
        }

        return $next($request);
    }
}

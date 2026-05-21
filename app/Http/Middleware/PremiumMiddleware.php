<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PremiumMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu.');
        }
        if (!$user->hasActivePremium()) {
            return redirect()->route('premium.plans')->with('warning', 'Fitur ini khusus member Premium.');
        }
        return $next($request);
    }
}

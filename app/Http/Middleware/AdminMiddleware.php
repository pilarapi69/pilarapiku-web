<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat masuk.');
        }
        if ($user->is_banned) {
            abort(403, 'Akun Anda telah diblokir.');
        }
        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next, $role): Response
    {
        // 🔥 CEK LOGIN DULU
        if (!auth()->check()) {
            abort(403, 'Silakan login terlebih dahulu');
        }

        // 🔥 CEK ROLE
        if (auth()->user()->role !== $role) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}
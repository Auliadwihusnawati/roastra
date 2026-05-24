<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsPelanggan
{
    /**
     * Handle an incoming request.
     * Hanya user dengan role 'pelanggan' yang bisa mengakses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || auth()->user()->role !== 'pelanggan') {
            abort(403, 'Akses ditolak. Anda bukan Pelanggan.');
        }

        return $next($request);
    }
}

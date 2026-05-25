<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfInternalRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            if (auth()->user()->role === 'admin') {
                return redirect()->route('dashboard'); // which handles admin dash
            } elseif (auth()->user()->role === 'kurir') {
                return redirect()->route('courier.dashboard');
            }
        }
        
        return $next($request);
    }
}

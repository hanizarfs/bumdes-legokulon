<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['loginError' => 'Silakan login terlebih dahulu.']);
        }

        if (!in_array(Auth::user()->role->role, $roles)) {
            return redirect()->route('home')->withErrors(['accessDenied' => 'Anda tidak memiliki akses ke halaman ini.']);
        }

        return $next($request);
    }
}

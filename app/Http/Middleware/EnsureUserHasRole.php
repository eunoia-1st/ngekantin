<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // 1. Tambahkan import ini

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 2. Ubah auth()->check() menjadi Auth::check()
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 3. Ubah auth()->user() menjadi Auth::user()
        if (Auth::user()->role !== $role) {
            if (Auth::user()->role === 'tenant') {
                return redirect('/tenant/dashboard');
            }
            return redirect('/menu');
        }

        return $next($request);
    }
}

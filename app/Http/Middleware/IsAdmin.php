<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        // Cek apakah user admin
        if (Auth::user()->role != 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            // ATAU bisa redirect ke halaman lain:
            return redirect()->route('home')->with('error', 'Tidak punya akses.');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
// HAPUS import LoginRequest
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Tangani request login.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi manual (tanpa LoginRequest)
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba login
        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->withInput();
        }

        // regenerate session
        $request->session()->regenerate();

        // Cek role admin
        // Kalau admin → ke admin.berita
if (Auth::user()->role === 'admin') {
    return redirect()->route('admin.berita.index');
}

// Kalau bukan admin → ke home
return redirect()->route('home');
    }

    /**
     * Logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

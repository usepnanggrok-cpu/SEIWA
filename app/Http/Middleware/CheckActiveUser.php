<?php

/**
 * File: app/Http/Middleware/CheckActiveUser.php
 * Fungsi: Middleware verifikasi status keaktifan user
 * Deskripsi: Mencegah pengguna berstatus 'inactive' untuk mengakses aplikasi dan memaksanya logout otomatis.
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->status === 'inactive') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi Administrator.']);
        }

        return $next($request);
    }
}

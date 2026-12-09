<?php

/**
 * File: app/Http/Middleware/AdminMiddleware.php
 * Fungsi: Middleware proteksi hak akses administrator
 * Deskripsi: Memastikan hanya pengguna dengan role 'admin' yang dapat mengakses rute-rute khusus administratif.
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check() || ! Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Administrator.');
        }

        return $next($request);
    }
}

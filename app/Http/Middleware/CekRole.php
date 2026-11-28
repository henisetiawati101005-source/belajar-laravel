<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Memeriksa role pengguna yang sedang login.
     * Pemakaian di route: ->middleware('role:admin') atau ->middleware('role:admin,mahasiswa')
     */
    public function handle(Request $request, Closure $next, string ...$role): Response
    {
        // Belum login: arahkan ke halaman login (modul perpus punya halaman login sendiri)
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Sudah login tetapi role tidak sesuai: tolak dengan 403
        if (Auth::user()->role !== $role) {
            abort(403, 'AKSES DITOLAK: Halaman ini khusus untuk Role ' . strtoupper(implode(' / ', $role)) . '!');
        }

        return $next($request);
    }
}

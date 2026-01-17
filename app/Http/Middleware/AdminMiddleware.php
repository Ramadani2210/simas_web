<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah sudah login DAN role-nya adalah 'admin'
        if (!Session::has('user_role') || Session::get('user_role') !== 'admin') {
            // Jika belum login atau bukan admin → redirect ke halaman login (default/login admin)
            return redirect()->route('login')
                ->with('error', 'Silakan login sebagai administrator terlebih dahulu.');
        }

        // Opsional: tambah pengecekan tambahan supaya session tidak rusak/corrupt
        if (!Session::has('user_id') || Session::get('user_id') !== 0) {
            // Untuk admin hardcoded, user_id = 0
            Session::flush(); // bersihkan session kalau tidak valid
            return redirect()->route('login')
                ->with('error', 'Sesi admin tidak valid. Silakan login kembali.');
        }

        return $next($request);
    }
}
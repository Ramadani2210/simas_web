<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class OrangTuaMiddleware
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
        // Cek apakah user sudah login DAN role-nya adalah 'orangtua'
        if (!Session::has('user_role') || Session::get('user_role') !== 'orangtua') {
            // Jika belum login atau bukan orang tua → redirect ke halaman login orang tua
            return redirect('/login/orangtua')
                ->with('error', 'Silakan login sebagai orang tua terlebih dahulu.');
        }

        // Opsional: tambah pengecekan tambahan kalau perlu (misal user_id ada)
        if (!Session::has('user_id') || !Session::has('user_siswa_id')) {
            Session::flush(); // bersihkan session kalau rusak
            return redirect('/login/orangtua')
                ->with('error', 'Sesi login tidak valid. Silakan login kembali.');
        }

        return $next($request);
    }
}
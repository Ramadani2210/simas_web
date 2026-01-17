<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('user_role') || Session::get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Anda harus login sebagai admin!']);
        }

        return $next($request);
    }
}
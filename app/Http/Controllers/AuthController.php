<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\OrangTua;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash; // ← tambah ini kalau mau upgrade password nanti

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showLoginOrangTua()
    {
        return view('auth.login-orangtua');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $email    = $request->email;
        $password = $request->password;

        // Cek Admin (hardcoded) - tetap sama
        if ($email === 'admin@simas.com' && $password === 'admin123') {
            Session::put('user_id', 0);
            Session::put('user_name', 'Administrator');
            Session::put('user_role', 'admin');
            Session::put('user_email', $email);
            Session::regenerate(); // ← tambah untuk keamanan session

            return redirect()->intended(route('admin.dashboard'));
        }

        // Cek Guru - tetap sama, tapi pakai guard-like check nanti di middleware
        $guru = Guru::where('email', $email)->first();
        if ($guru && $guru->password === md5($password)) {
            Session::put('user_id', $guru->id_guru);
            Session::put('user_name', $guru->nama_guru);
            Session::put('user_role', 'guru');
            Session::put('user_email', $guru->email);
            Session::regenerate();

            return redirect()->intended(route('guru.dashboard'));
        }

        return back()
            ->withErrors(['error' => 'Email atau password salah!'])
            ->withInput();
    }

    public function loginOrangTua(Request $request)
    {
        $request->validate([
            'no_hp'    => 'required',
            'password' => 'required'
        ]);

        $no_hp    = $request->no_hp;
        $password = $request->password;

        $orangTua = OrangTua::where('no_hp', $no_hp)->first();

        if ($orangTua && $orangTua->password === md5($password)) {
            Session::put('user_id', $orangTua->id_ortu);
            Session::put('user_name', $orangTua->nama);
            Session::put('user_role', 'orangtua');
            Session::put('user_siswa_id', $orangTua->id_siswa);
            Session::put('user_email', $orangTua->email ?? $no_hp); // fallback kalau email kosong
            Session::regenerate();

            return redirect()->intended(route('orangtua.dashboard'));
        }

        return back()
            ->withErrors(['error' => 'Nomor HP atau password salah!'])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Session::flush();
        Session::regenerateToken(); // ← tambah ini untuk keamanan CSRF setelah logout

        return redirect()->route('login')
            ->with('success', 'Berhasil logout!');
    }

    // Method helper opsional: cek apakah user sudah login & role sesuai
    // Bisa dipakai di middleware atau controller lain
    public static function checkRole($role)
    {
        return Session::has('user_role') && Session::get('user_role') === $role;
    }
}
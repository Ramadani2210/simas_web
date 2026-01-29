<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class GoogleLoginController extends Controller
{
    /**
     * Redirect user ke halaman login Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback dari Google setelah user login
     */
    public function handleGoogleCallback()
    {
        $email = null; // variabel untuk logging

        try {
            $googleUser = Socialite::driver('google')->user();

            $email = $googleUser->getEmail(); // simpan email untuk catch

            // Cari user berdasarkan email Google
            $user = User::where('email', $email)->first();

            if ($user) {
                // Update data dari Google (hanya kalau kolom ada)
                $updateData = [];

                if (Schema::hasColumn('users', 'google_id')) {
                    $updateData['google_id'] = $googleUser->getId();
                }

                if (Schema::hasColumn('users', 'name')) {
                    $updateData['name'] = $googleUser->getName() ?: $user->name;
                }

                if (Schema::hasColumn('users', 'avatar')) {
                    $updateData['avatar'] = $googleUser->getAvatar() ?: $user->avatar;
                }

                if (!empty($updateData)) {
                    $user->update($updateData);
                }

                // Cek apakah user ini admin
                if ($user->role === 'admin') {
                    // Login user dan ingat (remember me)
                    Auth::login($user, true);

                    // Langsung redirect ke dashboard admin
                    return redirect()->route('admin.dashboard');
                }

                // Bukan admin
                return redirect('/login')->with('error', 'Akun ini bukan admin. Silakan hubungi admin sekolah.');
            }

            // Email Google belum terdaftar
            return redirect('/login')->with('error', 'Akun Google tidak terdaftar sebagai admin. Silakan daftarkan terlebih dahulu.');

        } catch (\Exception $e) {
            // Log error lengkap
            Log::error('Google OAuth gagal', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'email' => $email ?? 'tidak diketahui',
            ]);

            // Pesan ramah ke user
            return redirect('/login')->with('error', 'Gagal login dengan Google. Coba lagi atau hubungi admin.');
        }
    }
}
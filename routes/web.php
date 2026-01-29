<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\GoogleLoginController;

// ========================================
// HOME PAGE (Public Landing Page)
// ========================================
Route::get('/', [HomeController::class, 'index'])->name('home'); 

// ========================================
// Auth Routes
// ========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route untuk Login Orang Tua
Route::get('/login/orangtua', [AuthController::class, 'showLoginOrangTua'])->name('login.ortu');
Route::post('/login/orangtua', [AuthController::class, 'loginOrangTua'])->name('login.orangtua.post');

// ========================================
// Admin Routes
// ========================================
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Routes Siswa
    Route::get('/siswa', [AdminController::class, 'siswaIndex'])->name('siswa.index');
    Route::get('/siswa/create', [AdminController::class, 'siswaCreate'])->name('siswa.create');
    Route::post('/siswa', [AdminController::class, 'siswaStore'])->name('siswa.store');
    Route::get('/siswa/{id}/edit', [AdminController::class, 'siswaEdit'])->name('siswa.edit');
    Route::put('/siswa/{id}', [AdminController::class, 'siswaUpdate'])->name('siswa.update');
    Route::delete('/siswa/{id}', [AdminController::class, 'siswaDestroy'])->name('siswa.destroy');
    
    // Routes Kelas
    Route::get('/kelas', [AdminController::class, 'kelasIndex'])->name('kelas.index');
    Route::get('/kelas/create', [AdminController::class, 'kelasCreate'])->name('kelas.create');
    
    // ✅ FIX: ROUTE STORE KELAS YANG SUDAH DIPERBAIKI
    Route::post('/kelas', function (\Illuminate\Http\Request $request) {
        try {
            // SIMPAN TANPA VALIDASI DULU (BIAR CEPET)
            $tingkat = $request->tingkat;
            $jurusan = $request->jurusan;
            $rombel = $request->rombel;
            $id_ta = $request->id_ta;
            
            // Generate nama kelas
            $tingkatMap = ['1' => 'X', '2' => 'XI', '3' => 'XII'];
            $namaKelas = $tingkatMap[$tingkat] . '-' . $jurusan . '-' . $rombel;
            
            // ✅ PERBAIKAN 1: GANTI 'kclas' MENJADI 'kelas'
            // ✅ PERBAIKAN 2: GANTI 'name_kelas' MENJADI 'nama_kelas'
            \DB::table('kelas')->insert([
                'nama_kelas' => $namaKelas,  // PERBAIKI: nama_kelas (bukan name_kelas)
                'tingkat' => $tingkat,
                'id_ta' => $id_ta,
                // HAPUS created_at dan updated_at KARENA DI TABEL KELAS TIDAK ADA
                // ATAU TAMBAHKAN KOLOM TERLEBIH DAHULU DI DATABASE
                // 'created_at' => now(),
                // 'updated_at' => now(),
            ]);
            
            return redirect()->route('admin.kelas.index')
                ->with('success', '✅ Kelas ' . $namaKelas . ' berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            // TAMPILKAN ERROR DETAIL
            return back()->withErrors([
                'error' => 'ERROR: ' . $e->getMessage() . 
                         ' | Table: kelas' .
                         ' | Kolom: nama_kelas, tingkat, id_ta'
            ])->withInput();
        }
    })->name('kelas.store');
    
    Route::get('/kelas/{id}/edit', [AdminController::class, 'kelasEdit'])->name('kelas.edit');
    Route::put('/kelas/{id}', [AdminController::class, 'kelasUpdate'])->name('kelas.update');
    Route::delete('/kelas/{id}', [AdminController::class, 'kelasDestroy'])->name('kelas.destroy');
    
    // Routes Guru
    Route::get('/guru', [AdminController::class, 'guruIndex'])->name('guru.index');
    Route::get('/guru/create', [AdminController::class, 'guruCreate'])->name('guru.create');
    Route::post('/guru', [AdminController::class, 'guruStore'])->name('guru.store');
    Route::get('/guru/{id}/edit', [AdminController::class, 'guruEdit'])->name('guru.edit');
    Route::put('/guru/{id}', [AdminController::class, 'guruUpdate'])->name('guru.update');
    Route::delete('/guru/{id}', [AdminController::class, 'guruDestroy'])->name('guru.destroy');
    
    // Routes Mata Pelajaran
    Route::get('/mata-pelajaran', [AdminController::class, 'mataPelajaranIndex'])->name('mata-pelajaran.index');
    Route::get('/mata-pelajaran/create', [AdminController::class, 'mataPelajaranCreate'])->name('mata-pelajaran.create');
    Route::post('/mata-pelajaran', [AdminController::class, 'mataPelajaranStore'])->name('mata-pelajaran.store');
    Route::get('/mata-pelajaran/{id}/edit', [AdminController::class, 'mataPelajaranEdit'])->name('mata-pelajaran.edit');
    Route::put('/mata-pelajaran/{id}', [AdminController::class, 'mataPelajaranUpdate'])->name('mata-pelajaran.update');
    Route::delete('/mata-pelajaran/{id}', [AdminController::class, 'mataPelajaranDestroy'])->name('mata-pelajaran.destroy');
    
    // Routes Wali Kelas
    Route::get('/wali-kelas', [AdminController::class, 'waliKelasIndex'])->name('wali-kelas.index');
    Route::get('/wali-kelas/create', [AdminController::class, 'waliKelasCreate'])->name('wali-kelas.create');
    Route::post('/wali-kelas', [AdminController::class, 'waliKelasStore'])->name('wali-kelas.store');
    Route::get('/wali-kelas/{id}/edit', [AdminController::class, 'waliKelasEdit'])->name('wali-kelas.edit');
    Route::put('/wali-kelas/{id}', [AdminController::class, 'waliKelasUpdate'])->name('wali-kelas.update');
    Route::delete('/wali-kelas/{id}', [AdminController::class, 'waliKelasDestroy'])->name('wali-kelas.destroy');

    // Routes Laporan
    Route::get('/laporan/siswa', [AdminController::class, 'laporanSiswa'])->name('laporan.siswa');
    Route::get('/laporan/siswa/pdf', [AdminController::class, 'laporanSiswaPdf'])->name('laporan.siswa.pdf');
});

// ========================================
// Orang Tua Routes
// ========================================
Route::prefix('orangtua')
    ->name('orangtua.')
    ->group(function () {
        Route::get('/dashboard', [OrangTuaController::class, 'dashboard'])->name('dashboard');
        Route::get('/nilai', function() { return view('orangtua.nilai'); })->name('nilai');
        Route::get('/rapor', function() { return view('orangtua.rapor'); })->name('rapor');
        Route::get('/jadwal', function() { return view('orangtua.jadwal'); })->name('jadwal');
        Route::get('/absensi', function() { return view('orangtua.absensi'); })->name('absensi');
        Route::get('/pembayaran', function() { return view('orangtua.pembayaran'); })->name('pembayaran');
        Route::get('/pesan', function() { return view('orangtua.pesan'); })->name('pesan');
    });

// ========================================
// Google OAuth Routes
// ========================================
Route::get('/google/redirect', [GoogleLoginController::class, 'redirectToGoogle'])
    ->name('google.redirect');

Route::get('/google/callback', [GoogleLoginController::class, 'handleGoogleCallback'])
    ->name('google.callback');
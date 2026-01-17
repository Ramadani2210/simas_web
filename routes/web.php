<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\HomeController; 

// ========================================
// HOME PAGE (Public Landing Page)
// ========================================
Route::get('/', [HomeController::class, 'index'])->name('home'); 

// ========================================
// Auth Routes
// ========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); // ← UBAH DARI '/' JADI '/login'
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
    Route::post('/kelas', [AdminController::class, 'kelasStore'])->name('kelas.store');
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
 //   ->middleware('orangtua')
    ->group(function () {
        Route::get('/dashboard', [OrangTuaController::class, 'dashboard'])->name('dashboard');
        Route::get('/absensi', [OrangTuaController::class, 'absensi'])->name('absensi');
        Route::get('/nilai', [OrangTuaController::class, 'nilai'])->name('nilai');
        Route::get('/jadwal', function() {
            return 'Jadwal - Coming Soon!';
        })->name('jadwal');
        Route::get('/rapor', function() {
            return 'Rapor - Coming Soon!';
        })->name('rapor');
    });
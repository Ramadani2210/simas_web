<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Siswa;
use App\Models\OrangTua;
use App\Models\Absensi;
use App\Models\Nilai;

class OrangTuaController extends Controller
{
    public function dashboard()
    {
        // Cek session manual
        if (!Session::has('user_role') || Session::get('user_role') !== 'orangtua') {
            return redirect('/login/orangtua')->with('error', 'Silakan login sebagai orang tua terlebih dahulu.');
        }

        // Ambil id_ortu dari session
        $id_ortu = Session::get('user_id');

        // Cari data orang tua
        $orangTua = OrangTua::find($id_ortu);

        if (!$orangTua) {
            Session::flush();
            return redirect('/login/orangtua')->with('error', 'Data orang tua tidak ditemukan.');
        }

        // Ambil data siswa
        $siswa = Siswa::with(['kelas.waliKelas.guru'])
            ->find($orangTua->id_siswa);

        if (!$siswa) {
            return redirect('/orangtua/dashboard')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Statistik Absensi - GANTI siswa_id → id_siswa
        $absensiStats = [
            'hadir'  => Absensi::where('id_siswa', $siswa->id)->where('status', 'H')->count(),
            'izin'   => Absensi::where('id_siswa', $siswa->id)->where('status', 'I')->count(),
            'sakit'  => Absensi::where('id_siswa', $siswa->id)->where('status', 'S')->count(),
            'alpha'  => Absensi::where('id_siswa', $siswa->id)->where('status', 'A')->count(),
        ];

        // Absensi Terbaru - GANTI siswa_id → id_siswa
        $absensiTerbaru = Absensi::with(['jadwal.mengajar.mataPelajaran'])
            ->where('id_siswa', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();

        // Nilai Terbaru - PASTIKAN di tabel nilai kolomnya juga id_siswa
        // Kalau beda nama, sesuaikan lagi nanti
        $nilaiTerbaru = Nilai::with(['mengajar.mataPelajaran', 'mengajar.guru'])
            ->where('id_siswa', $siswa->id)   // ← asumsi id_siswa, kalau beda ubah di sini
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('orangtua.dashboard', compact(
            'siswa',
            'orangTua',
            'absensiStats',
            'absensiTerbaru',
            'nilaiTerbaru'
        ));
    }

    private function getSiswaForCurrentOrtu()
    {
        if (!Session::has('user_role') || Session::get('user_role') !== 'orangtua') {
            return null;
        }

        $id_ortu = Session::get('user_id');
        $orangTua = OrangTua::find($id_ortu);

        if (!$orangTua) {
            return null;
        }

        return Siswa::find($orangTua->id_siswa);
    }

    public function absensi()
    {
        $siswa = $this->getSiswaForCurrentOrtu();

        if (!$siswa) {
            return redirect('/orangtua/dashboard')->with('error', 'Data siswa tidak ditemukan atau sesi tidak valid.');
        }

        // GANTI siswa_id → id_siswa
        $absensi = Absensi::with(['jadwal.mengajar.mataPelajaran'])
            ->where('id_siswa', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->paginate(20);

        return view('orangtua.absensi', compact('siswa', 'absensi'));
    }

    public function nilai()
    {
        $siswa = $this->getSiswaForCurrentOrtu();

        if (!$siswa) {
            return redirect('/orangtua/dashboard')->with('error', 'Data siswa tidak ditemukan atau sesi tidak valid.');
        }

        // GANTI siswa_id → id_siswa (asumsi sama dengan absensi)
        $nilai = Nilai::with(['mengajar.mataPelajaran', 'mengajar.guru'])
            ->where('id_siswa', $siswa->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orangtua.nilai', compact('siswa', 'nilai'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Nilai;
use App\Models\Kelas;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Halaman utama laporan (index)
    public function index()
    {
        return view('admin.laporan.index');
    }

    // Laporan Siswa
    public function siswa(Request $request)
    {
        $query = Siswa::with('kelas');

        // Filter sederhana (opsional)
        if ($request->kelas_id) {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->jenis_kelamin) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $siswa = $query->get();
        $kelas = Kelas::all();

        return view('admin.laporan.siswa', compact('siswa', 'kelas'));
    }

    // Laporan Absensi (contoh per bulan)
    public function absensi(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $absensi = Absensi::with('siswa')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get()
            ->groupBy('siswa_id');

        return view('admin.laporan.absensi', compact('absensi', 'bulan', 'tahun'));
    }

    // Laporan Nilai (contoh per siswa)
    public function nilai(Request $request)
    {
        $siswa = null;
        if ($request->siswa_id) {
            $siswa = Siswa::with(['nilai.mataPelajaran'])->find($request->siswa_id);
        }

        $allSiswa = Siswa::all();

        return view('admin.laporan.nilai', compact('siswa', 'allSiswa'));
    }

    // Tambah method lain sesuai kebutuhan (wali kelas, prestasi, dll)
}
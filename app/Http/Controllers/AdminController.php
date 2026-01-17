<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use App\Models\WaliKelas;
use App\Models\LaporanSemester;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // HAPUS CONSTRUCTOR, KITA CEK SESSION DI SETIAP METHOD

    // ==========================================
    // DASHBOARD
    // ==========================================
    
    public function dashboard()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();
        $totalMapel = MataPelajaran::count();
        
        return view('admin.dashboard', compact('totalSiswa', 'totalGuru', 'totalKelas', 'totalMapel'));
    }

    // ==========================================
    // CRUD SISWA
    // ==========================================
    
    public function siswaIndex()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $siswa = Siswa::with('kelas')->orderBy('nama_siswa')->paginate(10);
        return view('admin.siswa.index', compact('siswa'));
    }

    public function siswaCreate()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::all();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function siswaStore(Request $request)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $validated = $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'id_kelas' => 'nullable|exists:kelas,id_kelas'
        ]);

        Siswa::create($validated);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function siswaEdit($id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function siswaUpdate(Request $request, $id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nis' => 'required|unique:siswa,nis,' . $id . ',id_siswa',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'id_kelas' => 'nullable|exists:kelas,id_kelas'
        ]);

        $siswa->update($validated);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diupdate!');
    }

    public function siswaDestroy($id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus!');
    }

    // ==========================================
    // LAPORAN KEHADIRAN SEMESTER
    // ==========================================

    public function laporanSiswa(Request $request)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $query = LaporanSemester::with(['siswa' => function ($q) {
            $q->with('kelas');
        }]);

        if ($request->filled('siswa_id')) {
            $query->where('id_siswa', $request->siswa_id);
        }

        $laporan = $query->orderBy('tanggal_generate', 'desc')->get();

        $siswaList = Siswa::orderBy('nama_siswa')->get();

        return view('admin.laporan.siswa', compact('laporan', 'siswaList'));
    }

    public function laporanSiswaPdf(Request $request)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $query = LaporanSemester::with(['siswa' => function ($q) {
            $q->with('kelas');
        }]);

        if ($request->filled('siswa_id')) {
            $query->where('id_siswa', $request->siswa_id);
        }

        $laporan = $query->get();

        $pdf = Pdf::loadView('admin.laporan.siswa-pdf', compact('laporan'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-kehadiran-semester-' . date('Y-m-d') . '.pdf');
    }

    // ==========================================
    // CRUD GURU
    // ==========================================

    public function guruIndex()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::orderBy('nama_guru', 'asc')->paginate(10);
        return view('admin.guru.index', compact('guru'));
    }

    public function guruCreate()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return view('admin.guru.create');
    }

    public function guruStore(Request $request)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $validated = $request->validate([
            'NIP' => 'required|unique:guru,NIP',
            'nama_guru' => 'required',
            'email' => 'required|email|unique:guru,email',
            'password' => 'required|min:6'
        ]);

        $validated['password'] = md5($validated['password']);

        Guru::create($validated);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil ditambahkan!');
    }

    public function guruEdit($id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    public function guruUpdate(Request $request, $id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'NIP' => 'required|unique:guru,NIP,' . $id . ',id_guru',
            'nama_guru' => 'required',
            'email' => 'required|email|unique:guru,email,' . $id . ',id_guru'
        ]);

        if ($request->filled('password')) {
            $validated['password'] = md5($request->password);
        }

        $guru->update($validated);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil diupdate!');
    }

    public function guruDestroy($id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::findOrFail($id);
        
        if ($guru->waliKelas()->count() > 0) {
            return back()->withErrors(['error' => 'Tidak bisa menghapus guru yang masih menjadi wali kelas!']);
        }
        
        $guru->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil dihapus!');
    }

    // ==========================================
    // CRUD KELAS (SUDAH DIPERBAIKI & DILENGKAPI)
    // ==========================================

    public function kelasIndex()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::with(['siswa', 'tahunAjaran'])->withCount('siswa')->paginate(10);
        return view('admin.kelas.index', compact('kelas'));
    }

    public function kelasCreate()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $tahunAjaran = TahunAjaran::all();
        return view('admin.kelas.create', compact('tahunAjaran'));
    }

    public function kelasStore(Request $request)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        // Validasi sesuai field di form create.blade.php
        $validated = $request->validate([
            'tingkat' => 'required|in:1,2,3',
            'jurusan' => 'required|in:IPA,IPS', // sesuaikan dengan opsi di form
            'rombel' => 'required|in:A,B,C,D,E,F', // sesuaikan dengan opsi di form
            'id_ta' => 'required|exists:tahun_ajaran,id_ta'
        ]);

        // Generate nama_kelas otomatis
        $tingkatRoman = ['1' => 'X', '2' => 'XI', '3' => 'XII'][$validated['tingkat']];
        $namaKelas = $tingkatRoman . '-' . $validated['jurusan'] . '-' . $validated['rombel'];

        Kelas::create([
            'nama_kelas' => $namaKelas,
            'tingkat' => $validated['tingkat'],
            'id_ta' => $validated['id_ta']
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function kelasEdit($id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::findOrFail($id);
        $tahunAjaran = TahunAjaran::all();
        return view('admin.kelas.edit', compact('kelas', 'tahunAjaran'));
    }

    public function kelasUpdate(Request $request, $id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::findOrFail($id);

        // Validasi sama seperti store
        $validated = $request->validate([
            'tingkat' => 'required|in:1,2,3',
            'jurusan' => 'required|in:IPA,IPS',
            'rombel' => 'required|in:A,B,C,D,E,F',
            'id_ta' => 'required|exists:tahun_ajaran,id_ta'
        ]);

        // Generate ulang nama_kelas
        $tingkatRoman = ['1' => 'X', '2' => 'XI', '3' => 'XII'][$validated['tingkat']];
        $namaKelas = $tingkatRoman . '-' . $validated['jurusan'] . '-' . $validated['rombel'];

        $kelas->update([
            'nama_kelas' => $namaKelas,
            'tingkat' => $validated['tingkat'],
            'id_ta' => $validated['id_ta']
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diupdate!');
    }

    public function kelasDestroy($id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::findOrFail($id);
        
        if ($kelas->siswa()->count() > 0) {
            return back()->withErrors(['error' => 'Tidak bisa menghapus kelas yang masih memiliki siswa!']);
        }
        
        $kelas->delete();
        
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus!');
    }

    // ==========================================
    // CRUD WALI KELAS
    // ==========================================

    public function waliKelasIndex()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $waliKelas = WaliKelas::with(['guru', 'kelas', 'tahunAjaran'])->paginate(10);
        return view('admin.wali_kelas.index', compact('waliKelas'));
    }

    public function waliKelasCreate()
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::all();
        $kelas = Kelas::all();
        $tahunAjaran = TahunAjaran::all();

        return view('admin.wali_kelas.create', compact('guru', 'kelas', 'tahunAjaran'));
    }

    public function waliKelasStore(Request $request)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $validated = $request->validate([
            'id_guru' => 'required|exists:guru,id_guru',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'id_ta' => 'required|exists:tahun_ajaran,id_ta'
        ]);

        $exists = WaliKelas::where('id_kelas', $request->id_kelas)
                          ->where('id_ta', $request->id_ta)
                          ->exists();

        if ($exists) {
            return back()->withErrors(['error' => 'Kelas ini sudah memiliki wali kelas untuk tahun ajaran tersebut!']);
        }

        WaliKelas::create($validated);

        return redirect()->route('admin.wali-kelas.index')->with('success', 'Wali Kelas berhasil ditambahkan!');
    }

    public function waliKelasEdit($id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $waliKelas = WaliKelas::findOrFail($id);
        $guru = Guru::all();
        $kelas = Kelas::all();
        $tahunAjaran = TahunAjaran::all();

        return view('admin.wali_kelas.edit', compact('waliKelas', 'guru', 'kelas', 'tahunAjaran'));
    }

    public function waliKelasUpdate(Request $request, $id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $waliKelas = WaliKelas::findOrFail($id);

        $validated = $request->validate([
            'id_guru' => 'required|exists:guru,id_guru',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'id_ta' => 'required|exists:tahun_ajaran,id_ta'
        ]);

        $exists = WaliKelas::where('id_kelas', $request->id_kelas)
                          ->where('id_ta', $request->id_ta)
                          ->where('id_wali', '!=', $id)
                          ->exists();

        if ($exists) {
            return back()->withErrors(['error' => 'Kelas ini sudah memiliki wali kelas untuk tahun ajaran tersebut!']);
        }

        $waliKelas->update($validated);

        return redirect()->route('admin.wali-kelas.index')->with('success', 'Wali Kelas berhasil diupdate!');
    }

    public function waliKelasDestroy($id)
    {
        if (!session()->has('user_role') || session()->get('user_role') != 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $waliKelas = WaliKelas::findOrFail($id);
        $waliKelas->delete();

        return redirect()->route('admin.wali-kelas.index')->with('success', 'Wali Kelas berhasil dihapus!');
    }
}
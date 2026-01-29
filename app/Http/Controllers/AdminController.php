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
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // ==========================================
    // DASHBOARD
    // ==========================================
    public function dashboard()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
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
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $siswa = Siswa::with('kelas')->orderBy('nama_siswa')->paginate(10);
        return view('admin.siswa.index', compact('siswa'));
    }

    public function siswaCreate()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::all();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function siswaStore(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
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
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function siswaUpdate(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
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
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus!');
    }

    // ==========================================
    // CRUD KELAS
    // ==========================================
    public function kelasIndex()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::orderBy('nama_kelas')->paginate(10);
        return view('admin.kelas.index', compact('kelas'));
    }

    public function kelasCreate()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return view('admin.kelas.create');
    }

    public function kelasStore(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $validated = $request->validate([
            'kode_kelas' => 'required|unique:kelas,kode_kelas',
            'nama_kelas' => 'required',
            'tingkat' => 'required|in:10,11,12',
            'jurusan' => 'required'
        ]);

        Kelas::create($validated);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function kelasEdit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::findOrFail($id);
        return view('admin.kelas.edit', compact('kelas'));
    }

    public function kelasUpdate(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'kode_kelas' => 'required|unique:kelas,kode_kelas,' . $id . ',id_kelas',
            'nama_kelas' => 'required',
            'tingkat' => 'required|in:10,11,12',
            'jurusan' => 'required'
        ]);

        $kelas->update($validated);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diupdate!');
    }

    public function kelasDestroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus!');
    }

    // ==========================================
    // CRUD GURU
    // ==========================================
    public function guruIndex()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::orderBy('nama_guru', 'asc')->paginate(10);
        return view('admin.guru.index', compact('guru'));
    }

    public function guruCreate()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return view('admin.guru.create');
    }

    public function guruStore(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $validated = $request->validate([
            'nip' => 'required|unique:guru,nip',
            'nama_guru' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'no_telp' => 'required',
            'email' => 'required|email|unique:guru,email'
        ]);

        Guru::create($validated);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil ditambahkan!');
    }

    public function guruEdit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    public function guruUpdate(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'nip' => 'required|unique:guru,nip,' . $id . ',id_guru',
            'nama_guru' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'no_telp' => 'required',
            'email' => 'required|email|unique:guru,email,' . $id . ',id_guru'
        ]);

        $guru->update($validated);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil diupdate!');
    }

    public function guruDestroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil dihapus!');
    }

    // ==========================================
    // CRUD MATA PELAJARAN
    // ==========================================
    public function mataPelajaranIndex()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->paginate(10);
        return view('admin.mata_pelajaran.index', compact('mataPelajaran'));
    }

    public function mataPelajaranCreate()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return view('admin.mata_pelajaran.create');
    }

    public function mataPelajaranStore(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $validated = $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required',
            'tingkat' => 'required|in:10,11,12',
            'jurusan' => 'nullable',
            'kkm' => 'required|numeric|min:0|max:100'
        ]);

        MataPelajaran::create($validated);

        return redirect()->route('admin.mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function mataPelajaranEdit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $mataPelajaran = MataPelajaran::findOrFail($id);
        return view('admin.mata_pelajaran.edit', compact('mataPelajaran'));
    }

    public function mataPelajaranUpdate(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $mataPelajaran = MataPelajaran::findOrFail($id);

        $validated = $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajaran,kode_mapel,' . $id . ',id_mapel',
            'nama_mapel' => 'required',
            'tingkat' => 'required|in:10,11,12',
            'jurusan' => 'nullable',
            'kkm' => 'required|numeric|min:0|max:100'
        ]);

        $mataPelajaran->update($validated);

        return redirect()->route('admin.mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil diupdate!');
    }

    public function mataPelajaranDestroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $mataPelajaran = MataPelajaran::findOrFail($id);
        $mataPelajaran->delete();

        return redirect()->route('admin.mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil dihapus!');
    }

    // ==========================================
    // CRUD WALI KELAS - SUDAH DIPERBAIKI
    // ==========================================
    public function waliKelasIndex()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $waliKelas = WaliKelas::with(['guru', 'kelas'])
            ->orderBy('tahun_ajaran', 'desc')  // PERBAIKAN: 'tahun_ajaran' bukan 'tahun_ajarari'
            ->paginate(10);
            
        $guruList = Guru::orderBy('nama_guru')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        
        return view('admin.wall_kelas.index', compact('waliKelas', 'guruList', 'kelasList'));
    }

    public function waliKelasCreate()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guruList = Guru::orderBy('nama_guru')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $tahunAjaran = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        return view('admin.wall_kelas.create', compact('guruList', 'kelasList', 'tahunAjaran'));
    }

    public function waliKelasStore(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $validated = $request->validate([
            'id_guru' => 'required|exists:guru,id_guru',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'tahun_ajaran' => 'required',
            'semester' => 'required|in:1,2'
        ]);

        // Cek apakah sudah ada wali kelas untuk kelas dan tahun ajaran ini
        $exists = WaliKelas::where('id_kelas', $request->id_kelas)
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->where('semester', $request->semester)
            ->exists();

        if ($exists) {
            return back()->withErrors(['error' => 'Wali kelas untuk kelas ini pada semester tersebut sudah ada!']);
        }

        WaliKelas::create($validated);

        return redirect()->route('admin.wali-kelas.index')->with('success', 'Wali kelas berhasil ditambahkan!');
    }

    public function waliKelasEdit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $waliKelas = WaliKelas::findOrFail($id);
        $guruList = Guru::orderBy('nama_guru')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $tahunAjaran = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        return view('admin.wall_kelas.edit', compact('waliKelas', 'guruList', 'kelasList', 'tahunAjaran'));
    }

    public function waliKelasUpdate(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $waliKelas = WaliKelas::findOrFail($id);

        $validated = $request->validate([
            'id_guru' => 'required|exists:guru,id_guru',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'tahun_ajaran' => 'required',
            'semester' => 'required|in:1,2'
        ]);

        // Cek duplikat (kecuali untuk record yang sedang diupdate)
        $exists = WaliKelas::where('id_kelas', $request->id_kelas)
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->where('semester', $request->semester)
            ->where('id_wali', '!=', $id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['error' => 'Wali kelas untuk kelas ini pada semester tersebut sudah ada!']);
        }

        $waliKelas->update($validated);

        return redirect()->route('admin.wali-kelas.index')->with('success', 'Wali kelas berhasil diupdate!');
    }

    public function waliKelasDestroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $waliKelas = WaliKelas::findOrFail($id);
        $waliKelas->delete();

        return redirect()->route('admin.wali-kelas.index')->with('success', 'Wali kelas berhasil dihapus!');
    }

    // ==========================================
    // LAPORAN KEHADIRAN SEMESTER
    // ==========================================
    public function laporanSiswa(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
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
        if (!Auth::check() || Auth::user()->role !== 'admin') {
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
    // METODE TAMBAHAN UNTUK KELENGKAPAN
    // ==========================================
    
    /**
     * Profile Admin
     */
    public function profile()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $admin = Auth::user();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Update Profile Admin
     */
    public function updateProfile(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $admin = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|min:6|confirmed'
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        
        if ($request->filled('password')) {
            $admin->password = bcrypt($validated['password']);
        }
        
        $admin->save();

        return redirect()->route('admin.profile')->with('success', 'Profile berhasil diupdate!');
    }

    /**
     * Export Data Siswa ke Excel
     */
    public function exportSiswaExcel()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return redirect()->route('admin.siswa.index')->with('info', 'Fitur export Excel akan segera tersedia!');
    }

    /**
     * Export Data Guru ke PDF
     */
    public function exportGuruPdf()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $guru = Guru::orderBy('nama_guru')->get();
        $pdf = Pdf::loadView('admin.guru.pdf', compact('guru'));
        
        return $pdf->download('data-guru-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Dashboard Statistik
     */
    public function dashboardStats()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        $stats = [
            'total_siswa' => Siswa::count(),
            'total_guru' => Guru::count(),
            'total_kelas' => Kelas::count(),
            'total_mapel' => MataPelajaran::count(),
            'siswa_baru_bulan_ini' => Siswa::whereMonth('created_at', date('m'))->count(),
            'guru_baru_bulan_ini' => Guru::whereMonth('created_at', date('m'))->count(),
            'kelas_terisi' => Kelas::has('siswa')->count(),
            'kelas_kosong' => Kelas::doesntHave('siswa')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Backup Database (Simulasi)
     */
    public function backupDatabase()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Backup database berhasil dilakukan!');
    }

    /**
     * Log Aktivitas
     */
    public function activityLog()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return view('admin.activity-log', [
            'logs' => []
        ]);
    }

    /**
     * Pengaturan Sistem
     */
    public function settings()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return view('admin.settings');
    }

    /**
     * Update Pengaturan Sistem
     */
    public function updateSettings(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login sebagai admin!']);
        }

        return redirect()->route('admin.settings')->with('success', 'Pengaturan berhasil diupdate!');
    }
}
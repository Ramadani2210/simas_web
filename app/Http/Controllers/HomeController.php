<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;

class HomeController extends Controller
{
    public function index()
    {
        // Statistik untuk ditampilkan di home page
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();

        return view('home', compact('totalSiswa', 'totalGuru', 'totalKelas'));
    }
}
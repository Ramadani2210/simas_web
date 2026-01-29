<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran Semester - SIMAS</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12pt; 
            margin: 0;
            padding: 20px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #000; 
            padding: 8px; 
            text-align: center; 
        }
        th { 
            background-color: #f2f2f2; 
        }
        
        /* HEADER STYLE */
        .header-container {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 15px;
            margin-bottom: 25px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .logo-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 10px;
        }
        .logo-placeholder {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3498db, #2c3e50);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }
        .school-info {
            text-align: center;
        }
        .school-name {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
            color: #2c3e50;
        }
        .school-address {
            font-size: 14px;
            margin: 5px 0;
            color: #555;
        }
        .report-title {
            font-size: 20px;
            margin: 15px 0 5px 0;
            font-weight: bold;
            color: #e74c3c;
            text-transform: uppercase;
        }
        .report-subtitle {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 10px;
        }
        .report-date {
            font-size: 13px;
            color: #555;
            margin-top: 10px;
            font-style: italic;
        }
        
        /* BUTTON STYLE */
        .button-container {
            margin: 30px 0 20px 0;
            text-align: center;
        }
        .btn-dashboard {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-dashboard:hover {
            background: linear-gradient(to right, #2980b9, #1c5985);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }
        
        /* FOOTER */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 11px;
            color: #777;
        }
        
        .text-left { text-align: left; }
    </style>
</head>
<body>
    <!-- HEADER SECTION -->
    <div class="header-container">
        <div class="logo-header">
            <div class="logo-placeholder">
                LOGO
            </div>
            <div class="school-info">
                <h1 class="school-name">SMAN 1 BANGUN NEGERI</h1>
                <p class="school-address">Jalan Pendidikan No. 123, Kota Bangun Negeri</p>
                <p class="school-address">Telp: (021) 123456 | Email: info@sman1bangun.sch.id</p>
            </div>
        </div>
        
        <h2 class="report-title">LAPORAN KEHADIRAN SEMESTER SISWA</h2>
        <p class="report-subtitle">Sistem Informasi Akademik Sekolah (SIMAS)</p>
        <p class="report-date">Periode: Semester Ganjil 2025/2026 | Dicetak pada: {{ date('d F Y H:i:s') }}</p>
    </div>

    <!-- TABLE DATA -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpha</th>
                <th>Persentase</th>
                <th>Catatan</th>
                <th>Tanggal Generate</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $no => $lap)
                <tr>
                    <td>{{ $no + 1 }}</td>
                    <td class="text-left">{{ $lap->siswa->nama_siswa ?? '-' }}</td>
                    <td>{{ $lap->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $lap->jumlah_hadir }}</td>
                    <td>{{ $lap->jumlah_izin }}</td>
                    <td>{{ $lap->jumlah_sakit }}</td>
                    <td>{{ $lap->jumlah_alpha }}</td>
                    <td>{{ $lap->persentase_kehadiran }}%</td>
                    <td class="text-left">{{ $lap->catatan ?? '-' }}</td>
                    <td>{{ $lap->tanggal_generate ? \Carbon\Carbon::parse($lap->tanggal_generate)->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 20px; color: #999;">
                        Tidak ada data kehadiran untuk ditampilkan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- BUTTON KEMBALI KE DASHBOARD -->
    <div class="button-container">
        <a href="{{ url('/dashboard') }}" class="btn-dashboard">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Laporan ini digenerate otomatis oleh SIMAS v2.0 | Hak Cipta © 2025 SMAN 1 Bangun Negeri</p>
        <p>Halaman 1 dari 1</p>
    </div>
</body>
</html>
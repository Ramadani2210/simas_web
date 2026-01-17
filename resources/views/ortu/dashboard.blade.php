<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - SIMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #F3F4F6;
        }

        .navbar {
            background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h1 {
            font-size: 1.5em;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 30px;
        }

        .info-siswa-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5em;
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-label {
            color: #6B7280;
            font-size: 0.9em;
        }

        .hadir { color: #10B981; }
        .izin { color: #F59E0B; }
        .sakit { color: #3B82F6; }
        .alpha { color: #EF4444; }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .content-card h3 {
            margin-bottom: 20px;
            color: #1F2937;
        }

        .table {
            margin: 0;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .menu-item {
            background: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: #1F2937;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            color: #10B981;
        }

        .menu-icon {
            font-size: 2em;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>👨‍👩‍👧 Portal Orang Tua - SIMAS</h1>
        <div class="user-info">
            <span>{{ session('user_name') ?? Auth::user()->nama ?? 'Orang Tua' }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <!-- Info Siswa -->
        <div class="info-siswa-card">
            <div class="avatar">
                @if($siswa->jenis_kelamin == 'L')
                    👦
                @else
                    👧
                @endif
            </div>
            <div style="flex: 1;">
                <h2>{{ $siswa->nama }}</h2>
                <p style="color: #6B7280; margin: 5px 0;">
                    <strong>NIS:</strong> {{ $siswa->nis }} | 
                    <strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas ?? '-' }}
                </p>
                @if($siswa->kelas && $siswa->kelas->waliKelas && $siswa->kelas->waliKelas->isNotEmpty())
                <p style="color: #6B7280; margin: 5px 0;">
                    <strong>Wali Kelas:</strong> {{ $siswa->kelas->waliKelas->first()->guru->nama_guru ?? '-' }}
                </p>
                @endif
                @if($siswa->email)
                <p style="color: #6B7280; margin: 5px 0;">
                    <strong>Email:</strong> {{ $siswa->email }}
                </p>
                @endif
            </div>
        </div>

        <!-- Statistik Absensi -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number hadir">{{ $absensiStats['hadir'] }}</div>
                <div class="stat-label">✅ Hadir</div>
            </div>
            <div class="stat-card">
                <div class="stat-number izin">{{ $absensiStats['izin'] }}</div>
                <div class="stat-label">📋 Izin</div>
            </div>
            <div class="stat-card">
                <div class="stat-number sakit">{{ $absensiStats['sakit'] }}</div>
                <div class="stat-label">🤒 Sakit</div>
            </div>
            <div class="stat-card">
                <div class="stat-number alpha">{{ $absensiStats['alpha'] }}</div>
                <div class="stat-label">❌ Alpha</div>
            </div>
        </div>

        <!-- Absensi Terbaru -->
        <div class="content-card">
            <h3>📅 Absensi Terbaru</h3>
            @if($absensiTerbaru && $absensiTerbaru->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Mata Pelajaran</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($absensiTerbaru as $abs)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($abs->tanggal)->format('d M Y') }}</td>
                            <td>{{ $abs->jadwal->mengajar->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>
                                @if($abs->status == 'H')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($abs->status == 'I')
                                    <span class="badge bg-warning text-dark">Izin</span>
                                @elseif($abs->status == 'S')
                                    <span class="badge bg-info text-dark">Sakit</span>
                                @else
                                    <span class="badge bg-danger">Alpha</span>
                                @endif
                            </td>
                            <td>{{ $abs->keterangan ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada data absensi.
            </div>
            @endif
        </div>

        <!-- Nilai Terbaru -->
        <div class="content-card">
            <h3>📊 Nilai Terbaru</h3>
            @if($nilaiTerbaru && $nilaiTerbaru->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Tugas</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nilaiTerbaru as $n)
                        <tr>
                            <td>{{ $n->mengajar->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>{{ $n->mengajar->guru->nama_guru ?? '-' }}</td>
                            <td>{{ $n->nilai_tugas ?? '-' }}</td>
                            <td>{{ $n->nilai_uts ?? '-' }}</td>
                            <td>{{ $n->nilai_uas ?? '-' }}</td>
                            <td><strong>{{ $n->nilai_akhir ?? '-' }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada data nilai.
            </div>
            @endif
        </div>

        <!-- Menu Cepat -->
        <div class="menu-grid">
            <a href="{{ route('orangtua.absensi') }}" class="menu-item">
                <div class="menu-icon">📅</div>
                <div>Riwayat Absensi</div>
            </a>
            <a href="{{ route('orangtua.nilai') }}" class="menu-item">
                <div class="menu-icon">📊</div>
                <div>Lihat Semua Nilai</div>
            </a>
            <a href="#" class="menu-item">
                <div class="menu-icon">📄</div>
                <div>Rapor</div>
            </a>
            <a href="#" class="menu-item">
                <div class="menu-icon">📚</div>
                <div>Jadwal Pelajaran</div>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
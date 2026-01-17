<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SIMAS</title>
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
            background: linear-gradient(135deg, #4F46E5 0%, #6366F1 100%);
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

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2em;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 30px;
        }

        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .welcome-card h2 {
            color: #1F2937;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #6B7280;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8em;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, #4F46E5 0%, #6366F1 100%);
        }

        .stat-icon.success {
            background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, #F59E0B 0%, #EF4444 100%);
        }

        .stat-icon.info {
            background: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%);
        }

        .stat-content h3 {
            font-size: 2em;
            color: #1F2937;
            margin-bottom: 5px;
        }

        .stat-content p {
            color: #6B7280;
            font-size: 0.95em;
        }

        .quick-menu {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .quick-menu h3 {
            color: #1F2937;
            margin-bottom: 20px;
            font-size: 1.3em;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .menu-item {
            padding: 20px;
            background: #F9FAFB;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: #1F2937;
        }

        .menu-item:hover {
            background: #4F46E5;
            color: white;
            transform: translateY(-3px);
        }

        .menu-item-icon {
            font-size: 2em;
            margin-bottom: 10px;
        }

        .menu-item-text {
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: 500;
            margin-top: 10px;
        }

        .badge-success {
            background: #D1FAE5;
            color: #065F46;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🎓 SIMAS - Admin Panel</h1>
        <div class="navbar-right">
            <div class="user-info">
                <div class="user-avatar">👤</div>
                <div>
                    <div style="font-weight: 600;">{{ session('user_name') }}</div>
                    <div style="font-size: 0.85em; opacity: 0.8;">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>Selamat Datang, {{ session('user_name') }}! 👋</h2>
            <p>Anda login sebagai Administrator. Kelola seluruh sistem akademik sekolah dari sini.</p>
            @if(isset($tahunAjaranAktif))
                <div class="badge badge-success">
                    📅 Tahun Ajaran Aktif: {{ $tahunAjaranAktif->tahun }} - Semester {{ $tahunAjaranAktif->semester }}
                </div>
            @endif
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon primary">👨‍🎓</div>
                <div class="stat-content">
                    <h3>{{ $totalSiswa }}</h3>
                    <p>Total Siswa</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon success">👨‍🏫</div>
                <div class="stat-content">
                    <h3>{{ $totalGuru }}</h3>
                    <p>Total Guru</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon warning">🏫</div>
                <div class="stat-content">
                    <h3>{{ $totalKelas }}</h3>
                    <p>Total Kelas</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon info">📚</div>
                <div class="stat-content">
                    <h3>{{ $totalMapel }}</h3>
                    <p>Mata Pelajaran</p>
                </div>
            </div>
        </div>

        <div class="quick-menu">
            <h3>⚡ Menu Cepat</h3>
            <div class="menu-grid">
                <a href="{{ route('admin.siswa.index') }}" class="menu-item">
                    <div class="menu-item-icon">👨‍🎓</div>
                    <div class="menu-item-text">Kelola Siswa</div>
                </a>
                <a href="{{ route('admin.guru.index') }}" class="menu-item">
                    <div class="menu-item-icon">👨‍🏫</div>
                    <div class="menu-item-text">Kelola Guru</div>
                </a>
                <a href="{{ route('admin.kelas.index') }}" class="menu-item">
                    <div class="menu-item-icon">🏫</div>
                    <div class="menu-item-text">Kelola Kelas</div>
                </a>
                <a href="{{ route('admin.wali-kelas.index') }}" class="menu-item">
                    <div class="menu-item-icon">👔</div>
                    <div class="menu-item-text">Wali Kelas</div>
                </a>
               <a href="{{ route('admin.laporan.siswa') }}" class="menu-item">
                   <div class="menu-item-icon">📊</div>
                  <div class="menu-item-text">Laporan</div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Dashboard - SIMAS</title>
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
            background: linear-gradient(135deg, #3B82F6 0%, #6366F1 100%);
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
            max-width: 1200px;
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

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .menu-icon {
            font-size: 3em;
            margin-bottom: 15px;
        }

        .menu-card h3 {
            color: #1F2937;
            margin-bottom: 10px;
        }

        .menu-card p {
            color: #6B7280;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>👨‍🎓 SIMAS - Portal Siswa</h1>
        <div class="navbar-right">
            <span>Selamat datang, <strong>Siswa</strong></span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>Dashboard Siswa 👋</h2>
            <p>Lihat nilai, absensi, dan jadwal pelajaran Anda.</p>
        </div>

        <div class="menu-grid">
            <div class="menu-card">
                <div class="menu-icon">📊</div>
                <h3>Nilai Saya</h3>
                <p>Lihat semua nilai pelajaran</p>
            </div>
            <div class="menu-card">
                <div class="menu-icon">📝</div>
                <h3>Absensi Saya</h3>
                <p>Rekap kehadiran saya</p>
            </div>
            <div class="menu-card">
                <div class="menu-icon">📅</div>
                <h3>Jadwal Pelajaran</h3>
                <p>Jadwal belajar minggu ini</p>
            </div>
            <div class="menu-card">
                <div class="menu-icon">📄</div>
                <h3>Rapor</h3>
                <p>Download rapor semester</p>
            </div>
        </div>
    </div>
</body>
</html>
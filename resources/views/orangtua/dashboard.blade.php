<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - SIMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #F3F4F6 0%, #E5E7EB 100%);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar h1 {
            font-size: 1.5em;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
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
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .notification-badge {
            position: relative;
            cursor: pointer;
            font-size: 1.2em;
        }

        .notification-badge .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #EF4444;
            color: white;
            border-radius: 50%;
            padding: 4px 8px;
            font-size: 0.7em;
            min-width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 30px;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-text h2 {
            font-size: 1.8em;
            margin-bottom: 10px;
        }

        .welcome-text p {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .date-info {
            background: rgba(255, 255, 255, 0.2);
            padding: 15px 25px;
            border-radius: 15px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .info-siswa-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .avatar {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.8em;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .student-info h2 {
            color: #1F2937;
            margin-bottom: 8px;
            font-size: 1.8em;
        }

        .student-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 10px 0;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6B7280;
            font-size: 0.95em;
        }

        .meta-item i {
            color: #10B981;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: currentColor;
            opacity: 0.7;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            border-color: currentColor;
        }

        .stat-icon {
            font-size: 2.5em;
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .stat-number {
            font-size: 3em;
            font-weight: 800;
            margin: 10px 0;
            line-height: 1;
        }

        .stat-label {
            color: #6B7280;
            font-size: 1em;
            font-weight: 500;
        }

        .stat-trend {
            font-size: 0.9em;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .trend-up { color: #10B981; }
        .trend-down { color: #EF4444; }

        .hadir { color: #10B981; }
        .izin { color: #F59E0B; }
        .sakit { color: #3B82F6; }
        .alpha { color: #EF4444; }

        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .content-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 0;
        }

        .content-card h3 {
            margin-bottom: 25px;
            color: #1F2937;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.4em;
            padding-bottom: 15px;
            border-bottom: 2px solid #F3F4F6;
        }

        .chart-container {
            height: 250px;
            margin: 20px 0;
            position: relative;
        }

        .table {
            margin: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table thead th {
            background: #F9FAFB;
            color: #374151;
            font-weight: 600;
            border-bottom: 2px solid #E5E7EB;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
        }

        .badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .menu-item {
            background: white;
            padding: 25px 20px;
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: #1F2937;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .menu-item:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            color: #10B981;
            text-decoration: none;
        }

        .menu-icon {
            font-size: 2.8em;
            margin-bottom: 5px;
            transition: all 0.3s;
        }

        .menu-item:hover .menu-icon {
            transform: scale(1.2);
        }

        .btn-lihat-semua {
            background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-size: 0.95em;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-lihat-semua:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
            color: white;
            text-decoration: none;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6B7280;
        }

        .empty-state i {
            font-size: 3em;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .recent-activity {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-top: 30px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #F3F4F6;
            transition: all 0.3s;
        }

        .activity-item:hover {
            background: #F9FAFB;
            border-radius: 10px;
        }

        .activity-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2em;
        }

        @media (max-width: 992px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-banner {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
            }

            .navbar h1 {
                font-size: 1.3em;
            }

            .info-siswa-card {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .student-meta {
                justify-content: center;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .container {
                padding: 0 15px;
            }

            .content-card {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .stat-number {
                font-size: 2.5em;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>
            <i class="fas fa-school"></i>
            Portal Orang Tua - SIMAS
        </h1>
        <div class="user-info">
            <div class="notification-badge">
                <i class="fas fa-bell"></i>
                <span class="badge">3</span>
            </div>
            <span style="font-weight: 600;">Sri Wahyuni</span>
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="container">
        <!-- Alert Messages -->
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show fade-in" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show fade-in" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Welcome Banner -->
        <div class="welcome-banner fade-in">
            <div class="welcome-text">
                @php
                    $hour = date('H');
                    $greeting = $hour < 12 ? 'Pagi' : ($hour < 15 ? 'Siang' : ($hour < 19 ? 'Sore' : 'Malam'));
                @endphp
                <h2>Selamat {{ $greeting }}, Ibu Sri Wahyuni!</h2>
                <p>Pantau perkembangan akademik Andika dengan mudah</p>
            </div>
            <div class="date-info fade-in delay-1">
                <div style="font-size: 1.2em; font-weight: 600;">Selasa, 27 Januari 2026</div>
                <div style="font-size: 0.9em; opacity: 0.8;">Tahun Ajaran 2025/2026</div>
            </div>
        </div>

        <!-- Info Siswa -->
        <div class="info-siswa-card fade-in delay-1">
            <div class="avatar">
                👦
            </div>
            <div class="student-info" style="flex: 1;">
                <h2>Andika Pratama</h2>
                <div class="student-meta">
                    <div class="meta-item">
                        <i class="fas fa-id-card"></i>
                        <span>NIS: 20230045</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Kelas: X IPA 3</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Wali Kelas: Dr. Sari Dewi, M.Pd.</span>
                    </div>
                </div>
                <div class="student-meta">
                    <div class="meta-item">
                        <i class="fas fa-envelope"></i>
                        <span>andika.pratama@smansa.sch.id</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-phone"></i>
                        <span>081234567890</span>
                    </div>
                </div>
            </div>
            <div class="student-stats fade-in delay-2">
                <div style="display: flex; gap: 20px; text-align: center;">
                    <div>
                        <div style="font-size: 1.2em; font-weight: 700; color: #10B981;">
                            85.5
                        </div>
                        <div style="font-size: 0.9em; color: #6B7280;">Rata-rata Nilai</div>
                    </div>
                    <div style="width: 1px; background: #E5E7EB;"></div>
                    <div>
                        <div style="font-size: 1.2em; font-weight: 700; color: #3B82F6;">
                            #8
                        </div>
                        <div style="font-size: 0.9em; color: #6B7280;">Peringkat Kelas</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Dashboard -->
        <div class="stats-grid">
            <a href="/orangtua/absensi" class="stat-card fade-in delay-1 hadir">
                <div class="stat-icon">✅</div>
                <div class="stat-number">19</div>
                <div class="stat-label">Hadir</div>
                <div class="stat-trend">95% dari total hari</div>
            </a>

            <a href="/orangtua/absensi" class="stat-card fade-in delay-2 izin">
                <div class="stat-icon">📋</div>
                <div class="stat-number">1</div>
                <div class="stat-label">Izin</div>
                <div class="stat-trend">5% dari total hari</div>
            </a>

            <a href="/orangtua/absensi" class="stat-card fade-in delay-3 sakit">
                <div class="stat-icon">🤒</div>
                <div class="stat-number">1</div>
                <div class="stat-label">Sakit</div>
                <div class="stat-trend">5% dari total hari</div>
            </a>

            <a href="/orangtua/absensi" class="stat-card fade-in delay-4 alpha">
                <div class="stat-icon">⚠️</div>
                <div class="stat-number">0</div>
                <div class="stat-label">Alpha</div>
                <div class="stat-trend">0% dari total hari</div>
            </a>
        </div>

        <!-- Main Content Grid -->
        <div class="content-grid">
            <!-- Nilai Chart -->
            <div class="content-card fade-in delay-1">
                <h3>
                    <span><i class="fas fa-chart-line"></i> Perkembangan Nilai</span>
                </h3>
                <div class="chart-container">
                    <canvas id="nilaiChart"></canvas>
                </div>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="/orangtua/nilai" class="btn-lihat-semua">
                        <i class="fas fa-chart-bar"></i> Analisis Detail Nilai
                    </a>
                </div>
            </div>

            <!-- Absensi Terbaru -->
            <div class="content-card fade-in delay-2">
                <h3>
                    <span><i class="fas fa-calendar-check"></i> Absensi Terbaru (Januari 2024)</span>
                    <a href="/orangtua/absensi" class="btn-lihat-semua">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </h3>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Mapel</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <i class="far fa-calendar text-muted"></i>
                                    10/01
                                </td>
                                <td>
                                    <small>Matematika</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Hadir
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="far fa-calendar text-muted"></i>
                                    09/01
                                </td>
                                <td>
                                    <small>Fisika</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Hadir
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="far fa-calendar text-muted"></i>
                                    08/01
                                </td>
                                <td>
                                    <small>Biologi</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <i class="fas fa-thermometer"></i> Sakit
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="far fa-calendar text-muted"></i>
                                    05/01
                                </td>
                                <td>
                                    <small>Kimia</small>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-file-alt"></i> Izin
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="far fa-calendar text-muted"></i>
                                    04/01
                                </td>
                                <td>
                                    <small>Bahasa Inggris</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Hadir
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Nilai Terbaru -->
        <div class="content-card fade-in delay-3">
            <h3>
                <span><i class="fas fa-star"></i> Nilai Terbaru (Semester 1)</span>
                <a href="/orangtua/nilai" class="btn-lihat-semua">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Nilai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>Matematika</strong>
                            </td>
                            <td>
                                <small>Dr. Sari Dewi, M.Pd.</small>
                            </td>
                            <td>
                                <div style="font-weight: 700; font-size: 1.1em;">
                                    92
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Lulus
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Fisika</strong>
                            </td>
                            <td>
                                <small>Budi Santoso, S.Pd.</small>
                            </td>
                            <td>
                                <div style="font-weight: 700; font-size: 1.1em;">
                                    88
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Lulus
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Kimia</strong>
                            </td>
                            <td>
                                <small>Dewi Anggraeni, M.Pd.</small>
                            </td>
                            <td>
                                <div style="font-weight: 700; font-size: 1.1em;">
                                    85
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Lulus
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Biologi</strong>
                            </td>
                            <td>
                                <small>Ir. Ahmad Fauzi</small>
                            </td>
                            <td>
                                <div style="font-weight: 700; font-size: 1.1em;">
                                    82
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Lulus
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Bahasa Inggris</strong>
                            </td>
                            <td>
                                <small>Linda Sari, S.Pd.</small>
                            </td>
                            <td>
                                <div style="font-weight: 700; font-size: 1.1em;">
                                    79
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-exclamation-circle"></i> Cukup
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Menu Cepat -->
        <div class="menu-grid">
            <a href="/orangtua/absensi" class="menu-item fade-in delay-1">
                <div class="menu-icon">📅</div>
                <div>
                    <div style="font-weight: 600; font-size: 1.1em;">Absensi</div>
                    <small style="color: #6B7280;">Riwayat kehadiran</small>
                </div>
            </a>
            
            <a href="/orangtua/nilai" class="menu-item fade-in delay-2">
                <div class="menu-icon">📊</div>
                <div>
                    <div style="font-weight: 600; font-size: 1.1em;">Nilai</div>
                    <small style="color: #6B7280;">Detail nilai akademik</small>
                </div>
            </a>
            
            <a href="/orangtua/rapor" class="menu-item fade-in delay-3">
                <div class="menu-icon">📄</div>
                <div>
                    <div style="font-weight: 600; font-size: 1.1em;">Rapor</div>
                    <small style="color: #6B7280;">Laporan semester</small>
                </div>
            </a>
            
            <a href="/orangtua/jadwal" class="menu-item fade-in delay-4">
                <div class="menu-icon">📚</div>
                <div>
                    <div style="font-weight: 600; font-size: 1.1em;">Jadwal</div>
                    <small style="color: #6B7280;">Jadwal pelajaran</small>
                </div>
            </a>
            
            <a href="/orangtua/pembayaran" class="menu-item fade-in delay-1">
                <div class="menu-icon">💰</div>
                <div>
                    <div style="font-weight: 600; font-size: 1.1em;">Pembayaran</div>
                    <small style="color: #6B7280;">Status keuangan</small>
                </div>
            </a>
            
           
        </div>

        <!-- Recent Activity -->
        <div class="recent-activity fade-in delay-3">
            <h3 style="margin-bottom: 20px; color: #1F2937;">
                <i class="fas fa-history"></i> Aktivitas Terbaru
            </h3>
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600;">Nilai Matematika diperbarui</div>
                    <div style="font-size: 0.9em; color: #6B7280;">Nilai akhir: 92 (A)</div>
                </div>
                <div style="font-size: 0.85em; color: #9CA3AF;">
                    2 jam lalu
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600;">Absensi hari ini</div>
                    <div style="font-size: 0.9em; color: #6B7280;">Andika hadir di semua mata pelajaran</div>
                </div>
                <div style="font-size: 0.85em; color: #9CA3AF;">
                    5 jam lalu
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600;">Rapor Semester 1 siap</div>
                    <div style="font-size: 0.9em; color: #6B7280;">Rapor telah diterbitkan wali kelas</div>
                </div>
                <div style="font-size: 0.85em; color: #9CA3AF;">
                    1 hari lalu
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600;">Pesan dari Wali Kelas</div>
                    <div style="font-size: 0.9em; color: #6B7280;">Pertemuan orang tua tanggal 15 Januari</div>
                </div>
                <div style="font-size: 0.85em; color: #9CA3AF;">
                    2 hari lalu
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Chart
        document.addEventListener('DOMContentLoaded', function() {
            // Chart Data untuk presentasi
            const ctx = document.getElementById('nilaiChart').getContext('2d');
            const nilaiChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari'],
                    datasets: [{
                        label: 'Nilai Rata-rata',
                        data: [78, 80, 82, 84, 83, 85.5],
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.7)',
                            titleColor: '#FFFFFF',
                            bodyColor: '#FFFFFF',
                            borderColor: '#10B981',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 70,
                            max: 90,
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return value + ' poin';
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Auto hide alerts
            setTimeout(function() {
                let alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    let bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);

            // Notification click handler
            document.querySelector('.notification-badge').addEventListener('click', function() {
                alert('Anda memiliki 3 notifikasi baru:\n1. Pembayaran SPP bulan Januari\n2. Pertemuan orang tua\n3. Update jadwal ujian');
            });

            // Add hover effects to stat cards
            const statCards = document.querySelectorAll('.
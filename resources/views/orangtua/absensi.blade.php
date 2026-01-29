<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Siswa - SIMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .navbar-simas { 
            background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%); 
        }
        .container-main { 
            max-width: 1200px; 
            margin: 30px auto; 
            padding: 0 20px; 
        }
        .card-simas { 
            border-radius: 10px; 
            box-shadow: 0 3px 15px rgba(0,0,0,0.08); 
            border: none; 
        }
        .attendance-present { color: #198754; }
        .attendance-absent { color: #dc3545; }
        .attendance-permit { color: #ffc107; }
        .attendance-late { color: #fd7e14; }
        .calendar-day { 
            border: 1px solid #dee2e6; 
            border-radius: 5px; 
            padding: 10px; 
            height: 100px;
            position: relative;
        }
        .calendar-day.today { 
            border-color: #10B981;
            background-color: rgba(16, 185, 129, 0.1);
        }
        .calendar-day.weekend { background-color: #f8f9fa; }
        .attendance-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            position: absolute;
            bottom: 5px;
            right: 5px;
        }
        .attendance-dot.present { background-color: #198754; }
        .attendance-dot.absent { background-color: #dc3545; }
        .attendance-dot.permit { background-color: #ffc107; }
        .attendance-dot.late { background-color: #fd7e14; }
    </style>
</head>
<body>
    <!-- Navbar Konsisten -->
    <nav class="navbar navbar-simas navbar-expand-lg text-white shadow">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="{{ route('orangtua.dashboard') }}">
                <i class="fas fa-school me-2"></i> SIMAS - Portal Orang Tua
            </a>
            <div class="d-flex align-items-center">
                <span class="me-3"><i class="fas fa-user me-1"></i> Sri Wahyuni</span>
                <a href="{{ route('orangtua.dashboard') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container-main">
        <!-- HEADER KONSISTEN -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-primary mb-1"><i class="fas fa-calendar-check me-2"></i> Absensi Siswa</h2>
                <p class="text-muted">Kelas X IPA 3 | Semester 1 Tahun Ajaran 2025/2026</p>
            </div>
            <a href="{{ route('orangtua.dashboard') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <!-- Statistik Absensi -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card card-simas text-center h-100">
                    <div class="card-body py-4">
                        <h5 class="card-title text-muted">Kehadiran</h5>
                        <h1 class="attendance-present fw-bold">94%</h1>
                        <p class="text-muted mb-0">47 dari 50 hari</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas text-center h-100">
                    <div class="card-body py-4">
                        <h5 class="card-title text-muted">Terlambat</h5>
                        <h1 class="attendance-late fw-bold">3</h1>
                        <p class="text-muted mb-0">Januari 2026</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas text-center h-100">
                    <div class="card-body py-4">
                        <h5 class="card-title text-muted">Izin</h5>
                        <h1 class="attendance-permit fw-bold">2</h1>
                        <p class="text-muted mb-0">Semester 1</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas text-center h-100">
                    <div class="card-body py-4">
                        <h5 class="card-title text-muted">Tanpa Keterangan</h5>
                        <h1 class="attendance-absent fw-bold">1</h1>
                        <p class="text-muted mb-0">16 Jan 2026</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Siswa -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card card-simas h-100">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i> Informasi Siswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr>
                                        <td width="120"><strong>Nama Siswa</strong></td>
                                        <td>: Andika Pratama</td>
                                    </tr>
                                    <tr>
                                        <td><strong>NIS</strong></td>
                                        <td>: 20230045</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kelas</strong></td>
                                        <td>: X IPA 3</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Wali Kelas</strong></td>
                                        <td>: Dr. Sari Dewi, M.Pd.</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i> Catatan Kehadiran</h6>
                                    <p class="mb-0 small">Toleransi keterlambatan: 15 menit. Izin lebih dari 3 hari membutuhkan surat dokter.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-simas h-100">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i> Ringkasan Bulan Ini</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Hadir</span>
                            <span class="fw-bold attendance-present">18 hari</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Terlambat</span>
                            <span class="fw-bold attendance-late">2 hari</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Izin</span>
                            <span class="fw-bold attendance-permit">1 hari</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Alpa</span>
                            <span class="fw-bold attendance-absent">0 hari</span>
                        </div>
                        <hr>
                        <div class="text-center">
                            <h4 class="attendance-present mb-0">95%</h4>
                            <small class="text-muted">Presentase Januari 2026</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kalender Absensi -->
        <div class="card card-simas mb-4">
            <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Kalender Kehadiran Januari 2026</h5>
                <div>
                    <select class="form-select form-select-sm" style="width: auto; display: inline-block;">
                        <option>Januari 2026</option>
                        <option>Desember 2025</option>
                        <option>Februari 2026</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <!-- Header Hari -->
                <div class="row mb-3 text-center fw-bold">
                    <div class="col p-2 border bg-light">Minggu</div>
                    <div class="col p-2 border bg-light">Senin</div>
                    <div class="col p-2 border bg-light">Selasa</div>
                    <div class="col p-2 border bg-light">Rabu</div>
                    <div class="col p-2 border bg-light">Kamis</div>
                    <div class="col p-2 border bg-light">Jumat</div>
                    <div class="col p-2 border bg-light">Sabtu</div>
                </div>

                <!-- Minggu 1 -->
                <div class="row mb-2">
                    <div class="col calendar-day weekend">
                        <small class="text-muted">27</small>
                        <div class="attendance-dot absent"></div>
                    </div>
                    <div class="col calendar-day">
                        <small class="text-muted">28</small>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <small class="text-muted">29</small>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <small class="text-muted">30</small>
                        <div class="attendance-dot late"></div>
                    </div>
                    <div class="col calendar-day">
                        <small class="text-muted">31</small>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day today">
                        <strong>1</strong>
                        <small class="d-block text-success">Hari ini</small>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day weekend">
                        <small class="text-muted">2</small>
                        <div class="attendance-dot present"></div>
                    </div>
                </div>

                <!-- Minggu 2 -->
                <div class="row mb-2">
                    <div class="col calendar-day weekend">
                        <small class="text-muted">3</small>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>4</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>5</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>6</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>7</strong>
                        <div class="attendance-dot late"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>8</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day weekend">
                        <strong>9</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                </div>

                <!-- Minggu 3 (lanjutan) -->
                <div class="row mb-2">
                    <div class="col calendar-day weekend">
                        <strong>10</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>11</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>12</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>13</strong>
                        <div class="attendance-dot permit"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>14</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day">
                        <strong>15</strong>
                        <div class="attendance-dot present"></div>
                    </div>
                    <div class="col calendar-day weekend">
                        <strong>16</strong>
                        <div class="attendance-dot absent"></div>
                    </div>
                </div>

                <!-- Legend -->
                <div class="row mt-4">
                    <div class="col">
                        <div class="d-flex flex-wrap gap-3">
                            <div class="d-flex align-items-center">
                                <div class="attendance-dot present me-2"></div>
                                <span>Hadir</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="attendance-dot late me-2"></div>
                                <span>Terlambat</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="attendance-dot permit me-2"></div>
                                <span>Izin</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="attendance-dot absent me-2"></div>
                                <span>Alpa</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="border p-1 me-2" style="width: 20px; height: 20px; background-color: rgba(16, 185, 129, 0.1);"></div>
                                <span>Hari Ini</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Ketidakhadiran -->
        <div class="card card-simas">
            <div class="card-header bg-warning text-white py-3">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i> Riwayat Ketidakhadiran Semester 1 2025/2026</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="15%">Tanggal</th>
                                <th width="15%">Hari</th>
                                <th width="20%">Status</th>
                                <th width="50%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>16 Jan 2026</td>
                                <td>Jumat</td>
                                <td><span class="badge bg-danger">Alpa</span></td>
                                <td>Tidak hadir tanpa keterangan</td>
                            </tr>
                            <tr>
                                <td>13 Jan 2026</td>
                                <td>Selasa</td>
                                <td><span class="badge bg-warning">Izin</span></td>
                                <td>Izin sakit (surat dokter terlampir)</td>
                            </tr>
                            <tr>
                                <td>7 Jan 2026</td>
                                <td>Rabu</td>
                                <td><span class="badge bg-orange text-white" style="background-color: #fd7e14;">Terlambat</span></td>
                                <td>Terlambat 20 menit - macet di jalan</td>
                            </tr>
                            <tr>
                                <td>30 Des 2025</td>
                                <td>Selasa</td>
                                <td><span class="badge bg-orange text-white" style="background-color: #fd7e14;">Terlambat</span></td>
                                <td>Terlambat 15 menit</td>
                            </tr>
                            <tr>
                                <td>15 Des 2025</td>
                                <td>Rabu</td>
                                <td><span class="badge bg-warning">Izin</span></td>
                                <td>Izin keluarga - acara keluarga</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Note untuk Presentasi -->
        <div class="alert alert-info mt-4">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-info-circle fa-2x"></i>
                </div>
                <div>
                    <h6 class="alert-heading mb-2">Fitur Absensi untuk Orang Tua</h6>
                    <ul class="mb-0">
                        <li><strong>Monitoring real-time</strong> kehadiran siswa setiap hari</li>
                        <li><strong>Kalender visual</strong> dengan kode warna untuk berbagai status kehadiran</li>
                        <li><strong>Statistik kehadiran</strong> bulanan dan semester</li>
                        <li><strong>Notifikasi otomatis</strong> saat siswa tidak hadir tanpa keterangan</li>
                        <li><strong>Riwayat ketidakhadiran</strong> dengan detail alasan</li>
                        <li><strong>Header konsisten</strong> dengan tahun 2026 sesuai permintaan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Highlight hari ini di kalender
        document.addEventListener('DOMContentLoaded', function() {
            const todayCell = document.querySelector('.calendar-day.today');
            if (todayCell) {
                todayCell.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            // Tambahkan tooltip untuk dot absensi
            const dots = document.querySelectorAll('.attendance-dot');
            dots.forEach(dot => {
                const parentDay = dot.parentElement;
                const dayNumber = parentDay.querySelector('strong')?.textContent || 
                                  parentDay.querySelector('small')?.textContent;
                
                let status = '';
                if (dot.classList.contains('present')) status = 'Hadir';
                else if (dot.classList.contains('absent')) status = 'Alpa';
                else if (dot.classList.contains('permit')) status = 'Izin';
                else if (dot.classList.contains('late')) status = 'Terlambat';
                
                if (dayNumber && status) {
                    parentDay.title = `Tanggal ${dayNumber} Januari 2026: ${status}`;
                }
            });
        });
    </script>
</body>
</html>
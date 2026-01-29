<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pelajaran - SIMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-simas { background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%); }
        .container-main { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card-simas { border-radius: 10px; box-shadow: 0 3px 15px rgba(0,0,0,0.08); border: none; }
        .schedule-day { margin-bottom: 25px; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; }
        .day-header { background: #f8f9fa; padding: 15px; border-bottom: 1px solid #dee2e6; font-weight: 600; }
        .schedule-item { padding: 15px; border-bottom: 1px solid #f8f9fa; }
        .schedule-item:last-child { border-bottom: none; }
        .time-badge { background: #10B981; color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.9em; }
        .active-day { border-color: #10B981; background-color: rgba(16, 185, 129, 0.05); }
    </style>
</head>
<body>
    <!-- Simple Navbar -->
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-primary mb-1"><i class="fas fa-calendar-alt me-2"></i> Jadwal Pelajaran</h2>
                <p class="text-muted">Kelas X IPA 3 | Semester 1 2025/2026</p>
            </div>
            <a href="{{ route('orangtua.dashboard') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <!-- Filter -->
        <div class="card card-simas mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <h6 class="mb-2">Pilih Hari:</h6>
                        <div class="btn-group w-100" role="group">
                            <button type="button" class="btn btn-outline-primary active" onclick="showDay('senin')">Senin</button>
                            <button type="button" class="btn btn-outline-primary" onclick="showDay('selasa')">Selasa</button>
                            <button type="button" class="btn btn-outline-primary" onclick="showDay('rabu')">Rabu</button>
                            <button type="button" class="btn btn-outline-primary" onclick="showDay('kamis')">Kamis</button>
                            <button type="button" class="btn btn-outline-primary" onclick="showDay('jumat')">Jumat</button>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <h6 class="mb-2">Pekan:</h6>
                        <select class="form-select">
                            <option>Pekan 1 (7 Jan - 13 Jan 2026)</option>
                            <option>Pekan 2 (14 Jan - 20 Jan 2026)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <h6 class="mb-2">Aksi:</h6>
                        <div class="d-grid">
                            <button class="btn btn-primary" onclick="showToday()">
                                <i class="fas fa-calendar-day me-2"></i>Lihat Hari Ini
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadwal Senin -->
        <div class="schedule-day active-day" id="senin">
            <div class="day-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-check me-2"></i> Senin, 8 Januari 2026</span>
                <span class="badge bg-success">Hari Ini</span>
            </div>
            
            <div class="schedule-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <span class="time-badge">07:00 - 08:30</span>
                    </div>
                    <div class="col-md-7">
                        <h6 class="mb-1">Matematika</h6>
                        <small class="text-muted">Dr. Sari Dewi, M.Pd.</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-light text-dark">Ruang 301</span>
                    </div>
                </div>
            </div>

            <div class="schedule-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <span class="time-badge">08:30 - 10:00</span>
                    </div>
                    <div class="col-md-7">
                        <h6 class="mb-1">Fisika</h6>
                        <small class="text-muted">Budi Santoso, S.Pd.</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-light text-dark">Lab. Fisika</span>
                    </div>
                </div>
            </div>

            <div class="schedule-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <span class="time-badge">10:30 - 12:00</span>
                    </div>
                    <div class="col-md-7">
                        <h6 class="mb-1">Kimia</h6>
                        <small class="text-muted">Dewi Anggraeni, M.Pd.</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-light text-dark">Lab. Kimia</span>
                    </div>
                </div>
            </div>

            <div class="schedule-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <span class="time-badge">13:00 - 14:30</span>
                    </div>
                    <div class="col-md-7">
                        <h6 class="mb-1">Bahasa Inggris</h6>
                        <small class="text-muted">Linda Sari, S.Pd.</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-light text-dark">Ruang 302</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadwal Selasa (hidden) -->
        <div class="schedule-day" id="selasa" style="display: none;">
            <div class="day-header">
                <i class="fas fa-calendar me-2"></i> Selasa, 9 Januari 2026
            </div>
            <div class="schedule-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <span class="time-badge">07:00 - 08:30</span>
                    </div>
                    <div class="col-md-7">
                        <h6 class="mb-1">Biologi</h6>
                        <small class="text-muted">Ir. Ahmad Fauzi</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-light text-dark">Lab. Biologi</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadwal Rabu (hidden) -->
        <div class="schedule-day" id="rabu" style="display: none;">
            <div class="day-header">
                <i class="fas fa-calendar me-2"></i> Rabu, 10 Januari 2026
            </div>
            <div class="schedule-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <span class="time-badge">07:00 - 08:30</span>
                    </div>
                    <div class="col-md-7">
                        <h6 class="mb-1">Matematika</h6>
                        <small class="text-muted">Dr. Sari Dewi, M.Pd.</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-light text-dark">Ruang 301</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Ujian -->
        <div class="card card-simas mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i> Jadwal Ujian Mendatang</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-warning mb-0">
                            <h6><i class="fas fa-exclamation-circle me-2"></i> UTS Semester 1</h6>
                            <p class="mb-1"><strong>Tanggal:</strong> 15 - 20 Januari 2026</p>
                            <p class="mb-0"><strong>Status:</strong> <span class="badge bg-warning">Akan Datang</span></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-light mb-0">
                            <h6><i class="fas fa-flask me-2"></i> Ujian Praktikum Kimia</h6>
                            <p class="mb-1"><strong>Tanggal:</strong> 25 Januari 2026</p>
                            <p class="mb-0"><strong>Waktu:</strong> 10:00 - 12:00 | <strong>Tempat:</strong> Lab. Kimia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Note -->
        <div class="alert alert-info mt-4">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Fitur Jadwal:</strong> Orang tua dapat melihat jadwal harian/mingguan, jadwal ujian, dan menerima notifikasi jika ada perubahan jadwal.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showDay(day) {
            // Sembunyikan semua hari
            document.querySelectorAll('.schedule-day').forEach(el => {
                el.style.display = 'none';
                el.classList.remove('active-day');
            });
            
            // Update tombol
            document.querySelectorAll('.btn-group .btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Tampilkan hari yang dipilih
            const selectedDay = document.getElementById(day);
            if (selectedDay) {
                selectedDay.style.display = 'block';
                selectedDay.classList.add('active-day');
            }
        }
        
        function showToday() {
            // Reset ke hari Senin (simulasi hari ini)
            showDay('senin');
            alert('Menampilkan jadwal hari ini (Senin)');
        }
    </script>
</body>
</html>
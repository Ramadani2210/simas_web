<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai Akademik - SIMAS</title>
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
        .stats-card {
            transition: transform 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .badge-grade-a { background-color: #198754; }
        .badge-grade-b { background-color: #0dcaf0; }
        .badge-grade-c { background-color: #ffc107; color: #000; }
        .table-hover tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.05);
        }
    </style>
</head>
<body>
    <!-- Navbar (sama dengan rapor dan jadwal) -->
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
        <!-- HEADER KONSISTEN (sama seperti rapor dan jadwal) -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-primary mb-1"><i class="fas fa-chart-bar me-2"></i> Nilai Akademik</h2>
                <p class="text-muted">Kelas X IPA 3 | Semester 1 2023/2024</p>
            </div>
            <a href="{{ route('orangtua.dashboard') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <!-- Info Siswa -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card card-simas">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Informasi Siswa</h6>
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
                                <h6 class="text-muted mb-2">Progress Semester</h6>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="flex-grow-1 me-3">
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 80%;" 
                                                 aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <span class="fw-bold">80%</span>
                                </div>
                                <p class="mb-0"><small class="text-muted">Minggu ke-16 dari 20 minggu semester</small></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-simas h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <h5 class="text-muted mb-3">Rata-rata Semester</h5>
                        <h1 class="display-4 text-success fw-bold mb-2">85.5</h1>
                        <span class="badge bg-success fs-6 px-3 py-2">B+ (Baik)</span>
                        <p class="text-muted mt-3 mb-0">Peringkat #8 dari 40 siswa</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Ringkas -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card card-simas stats-card h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-star fa-2x text-primary"></i>
                        </div>
                        <h5 class="card-title text-muted">Nilai Tertinggi</h5>
                        <h2 class="text-primary fw-bold">92</h2>
                        <p class="text-muted mb-0">Matematika</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas stats-card h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-chart-line fa-2x text-warning"></i>
                        </div>
                        <h5 class="card-title text-muted">Nilai Terendah</h5>
                        <h2 class="text-warning fw-bold">79</h2>
                        <p class="text-muted mb-0">Bahasa Inggris</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas stats-card h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <h5 class="card-title text-muted">Mata Pelajaran</h5>
                        <h2 class="text-success fw-bold">5/5</h2>
                        <p class="text-muted mb-0">Semua di atas KKM</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas stats-card h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-exclamation-triangle fa-2x text-info"></i>
                        </div>
                        <h5 class="card-title text-muted">Perhatian</h5>
                        <h2 class="text-info fw-bold">1</h2>
                        <p class="text-muted mb-0">Butuh perbaikan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Nilai Detail -->
        <div class="card card-simas mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i> Detail Nilai Mata Pelajaran</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="25%">Mata Pelajaran</th>
                                <th width="25%">Guru</th>
                                <th width="10%" class="text-center">Tugas</th>
                                <th width="10%" class="text-center">UTS</th>
                                <th width="10%" class="text-center">UAS</th>
                                <th width="10%" class="text-center">Nilai Akhir</th>
                                <th width="10%" class="text-center">Predikat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong><i class="fas fa-calculator me-2 text-primary"></i> Matematika</strong></td>
                                <td>Dr. Sari Dewi, M.Pd.</td>
                                <td class="text-center">90</td>
                                <td class="text-center">95</td>
                                <td class="text-center">90</td>
                                <td class="text-center"><span class="badge badge-grade-a">92</span></td>
                                <td class="text-center"><span class="badge bg-success">A</span></td>
                            </tr>
                            <tr>
                                <td><strong><i class="fas fa-atom me-2 text-info"></i> Fisika</strong></td>
                                <td>Budi Santoso, S.Pd.</td>
                                <td class="text-center">85</td>
                                <td class="text-center">90</td>
                                <td class="text-center">88</td>
                                <td class="text-center"><span class="badge badge-grade-a">88</span></td>
                                <td class="text-center"><span class="badge bg-success">A</span></td>
                            </tr>
                            <tr>
                                <td><strong><i class="fas fa-flask me-2 text-danger"></i> Kimia</strong></td>
                                <td>Dewi Anggraeni, M.Pd.</td>
                                <td class="text-center">80</td>
                                <td class="text-center">85</td>
                                <td class="text-center">88</td>
                                <td class="text-center"><span class="badge badge-grade-b">85</span></td>
                                <td class="text-center"><span class="badge bg-primary">B+</span></td>
                            </tr>
                            <tr>
                                <td><strong><i class="fas fa-dna me-2 text-success"></i> Biologi</strong></td>
                                <td>Ir. Ahmad Fauzi</td>
                                <td class="text-center">78</td>
                                <td class="text-center">85</td>
                                <td class="text-center">82</td>
                                <td class="text-center"><span class="badge badge-grade-b">82</span></td>
                                <td class="text-center"><span class="badge bg-primary">B</span></td>
                            </tr>
                            <tr>
                                <td><strong><i class="fas fa-language me-2 text-warning"></i> Bahasa Inggris</strong></td>
                                <td>Linda Sari, S.Pd.</td>
                                <td class="text-center">75</td>
                                <td class="text-center">80</td>
                                <td class="text-center">80</td>
                                <td class="text-center"><span class="badge badge-grade-c">79</span></td>
                                <td class="text-center"><span class="badge bg-warning text-dark">C+</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Grafik Perkembangan -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card card-simas h-100">
                    <div class="card-header bg-info text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i> Trend Nilai Semester</h5>
                    </div>
                    <div class="card-body">
                        <!-- Placeholder untuk grafik -->
                        <div class="text-center py-5">
                            <i class="fas fa-chart-bar fa-4x text-info mb-3"></i>
                            <h5>Grafik Perkembangan Nilai</h5>
                            <p class="text-muted">Visualisasi data nilai per bulan akan ditampilkan di sini.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card card-simas h-100">
                    <div class="card-header bg-warning text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i> Rekomendasi Pembelajaran</h5>
                    </div>
                    <div class="card-body">
                        <h6><i class="fas fa-language me-2 text-warning"></i> Bahasa Inggris (79)</h6>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 79%"></div>
                        </div>
                        
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Fokus:</strong> Vocabulary & Grammar
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Saran:</strong> 30 menit/hari listening practice
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Target:</strong> Nilai ≥ 85 di UTS mendatang
                            </li>
                        </ul>
                        
                        <div class="mt-3">
                            <button class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-book me-1"></i> Lihat Materi Remedial
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Note untuk Presentasi -->
        <div class="alert alert-info mt-1">
            <div class="d-flex">
                <div class="me-1">
                    <i class="fas fa-info-circle fa-2x"></i>
                </div>
                <div>
                    <h6 class="alert-heading mb-2">Fitur Nilai</h6>
                    <p class="mb-0">Halaman nilai akademik Sekolah</p>
                    <ul class="mb-0">
                    
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script kecil untuk interaksi
        document.addEventListener('DOMContentLoaded', function() {
            // Highlight baris dengan nilai terendah
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const nilaiCell = row.querySelector('td:nth-child(6)');
                if (nilaiCell) {
                    const nilai = parseInt(nilaiCell.textContent);
                    if (nilai < 80) {
                        row.style.backgroundColor = 'rgba(255, 193, 7, 0.1)';
                    }
                }
            });
            
            // Tooltip untuk ikon
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>
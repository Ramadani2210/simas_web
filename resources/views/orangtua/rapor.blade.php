<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapor Digital - SIMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-simas { background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%); }
        .container-main { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .card-simas { border-radius: 10px; box-shadow: 0 3px 15px rgba(0,0,0,0.08); border: none; }
        .rapor-header { border-bottom: 3px solid #10B981; padding-bottom: 15px; }
        .signature-line { border-top: 1px solid #000; width: 200px; margin: 0 auto; }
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
                <h2 class="text-primary mb-1"><i class="fas fa-file-alt me-2"></i> Rapor Digital</h2>
                <p class="text-muted">Semester 1 Tahun Ajaran 2025/2026</p>
            </div>
            <div>
                <a href="{{ route('orangtua.dashboard') }}" class="btn btn-outline-primary me-2">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <button class="btn btn-success" onclick="alert('Fitur download PDF akan tersedia!')">
                    <i class="fas fa-download me-2"></i>Download
                </button>
            </div>
        </div>

        <!-- Info Siswa -->
        <div class="card card-simas mb-4">
            <div class="card-body">
                <div class="rapor-header mb-4">
                    <div class="text-center mb-3">
                        <h3 class="text-primary">SMAN 1 CERDAS</h3>
                        <h5>RAPOR HASIL BELAJAR</h5>
                        <p class="mb-0">Semester 1 Tahun Ajaran 2025/2026</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-sm">
                                <tr><td width="150"><strong>Nama Siswa</strong></td><td>: Andika Pratama</td></tr>
                                <tr><td><strong>NIS</strong></td><td>: 20230045</td></tr>
                                <tr><td><strong>Kelas</strong></td><td>: X IPA 3</td></tr>
                                <tr><td><strong>Wali Kelas</strong></td><td>: Dr. Sari Dewi, M.Pd.</td></tr>
                            </table>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="border p-3">
                                <h6>Nilai Rata-rata</h6>
                                <h1 class="text-success">85.5</h1>
                                <span class="badge bg-success">B+</span>
                                <p class="small mt-2 mb-0">Predikat: <strong>Baik</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Nilai Rapor -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%">No</th>
                                <th width="25%">Mata Pelajaran</th>
                                <th width="15%" class="text-center">Pengetahuan</th>
                                <th width="15%" class="text-center">Keterampilan</th>
                                <th width="15%" class="text-center">Nilai Akhir</th>
                                <th width="15%" class="text-center">Predikat</th>
                                <th width="10%" class="text-center">KKM</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><strong>Matematika</strong></td>
                                <td class="text-center">92</td>
                                <td class="text-center">90</td>
                                <td class="text-center"><span class="badge bg-success">91</span></td>
                                <td class="text-center"><span class="badge bg-success">A</span></td>
                                <td class="text-center">75</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><strong>Fisika</strong></td>
                                <td class="text-center">88</td>
                                <td class="text-center">85</td>
                                <td class="text-center"><span class="badge bg-success">86.5</span></td>
                                <td class="text-center"><span class="badge bg-success">A</span></td>
                                <td class="text-center">75</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><strong>Kimia</strong></td>
                                <td class="text-center">85</td>
                                <td class="text-center">80</td>
                                <td class="text-center"><span class="badge bg-primary">82.5</span></td>
                                <td class="text-center"><span class="badge bg-primary">B+</span></td>
                                <td class="text-center">75</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td><strong>Biologi</strong></td>
                                <td class="text-center">82</td>
                                <td class="text-center">80</td>
                                <td class="text-center"><span class="badge bg-primary">81</span></td>
                                <td class="text-center"><span class="badge bg-primary">B</span></td>
                                <td class="text-center">75</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><strong>Bahasa Inggris</strong></td>
                                <td class="text-center">79</td>
                                <td class="text-center">75</td>
                                <td class="text-center"><span class="badge bg-warning">77</span></td>
                                <td class="text-center"><span class="badge bg-warning">C+</span></td>
                                <td class="text-center">75</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Catatan Wali Kelas -->
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-comment-alt me-2"></i> Catatan Wali Kelas</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-4">Andika menunjukkan perkembangan yang baik dalam akademik. Partisipasi aktif di kelas sangat diapresiasi. Untuk semester depan, disarankan lebih fokus pada mata pelajaran Bahasa Inggris dan meningkatkan keaktifan dalam diskusi kelompok.</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6 text-center">
                                <p class="mb-1">Wali Kelas,</p>
                                <div class="signature-line my-2"></div>
                                <strong>Dr. Sari Dewi, M.Pd.</strong><br>
                                <small>NIP. 19801234 202001 1 001</small>
                            </div>
                            <div class="col-md-6 text-center">
                                <p class="mb-1">Kepala Sekolah,</p>
                                <div class="signature-line my-2"></div>
                                <strong>Drs. H. Bambang Santoso, M.Pd.</strong><br>
                                <small>NIP. 19751234 199003 1 001</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Note -->
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Fitur Rapor:</strong> Rapor digital ini telah ditandatangani secara elektronik. 
            Orang tua dapat mengunduh PDF untuk keperluan administrasi.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
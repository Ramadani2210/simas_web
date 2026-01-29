@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- HEADER LAPORAN -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <!-- LOGO -->
                <div class="col-auto">
                    <div class="logo-placeholder d-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px; background: linear-gradient(135deg, #3498db, #2c3e50); border-radius: 10px;">
                        <span class="text-white fw-bold">LOGO</span>
                    </div>
                </div>
                
                <!-- INFO SEKOLAH -->
                <div class="col">
                    <h1 class="mb-1" style="font-size: 24px; color: #2c3e50; font-weight: bold;">
                        SMAN 1 BANGUN NEGERI
                    </h1>
                    <p class="mb-1 text-muted" style="font-size: 14px;">
                        Jalan Pendidikan No. 123, Kota Bangun Negeri
                    </p>
                    <p class="mb-1 text-muted" style="font-size: 14px;">
                        Telp: (021) 123456 | Email: info@sman1bangun.sch.id
                    </p>
                </div>
                
                <!-- JUDUL Halaman -->
                <div class="col-auto text-end">
                    <h2 class="mb-1" style="color: #e74c3c; font-weight: bold; font-size: 20px;">
                        MENU LAPORAN SISTEM
                    </h2>
                    <p class="mb-0 text-muted" style="font-size: 14px;">
                        Semester Ganjil 2025/2026
                    </p>
                    <p class="mb-0 text-muted" style="font-size: 13px; font-style: italic;">
                        Tanggal: {{ date('d F Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-0" style="color: #2c3e50;">
                    <i class="bi bi-bar-chart-line me-2"></i> Pilih Jenis Laporan
                </h3>
                <p class="mb-0 text-muted small">Pilih salah satu laporan yang ingin dilihat atau dicetak</p>
            </div>
            <span class="badge bg-primary">SIMAS v2.0</span>
        </div>
        
        <div class="card-body">
            <div class="row">
                <!-- LAPORAN DATA SISWA -->
                <div class="col-md-4 mb-4">
                    <a href="{{ route('admin.laporan.siswa') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="icon-wrapper mb-3" 
                                     style="width: 70px; height: 70px; margin: 0 auto; background: linear-gradient(135deg, #3498db, #2980b9); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-people-fill text-white" style="font-size: 32px;"></i>
                                </div>
                                <h4 class="card-title text-primary mb-2">Laporan Data Siswa</h4>
                                <p class="card-text text-muted">Rekap seluruh data siswa beserta informasi kelas dan NIS</p>
                                <div class="mt-3">
                                    <span class="badge bg-primary rounded-pill">Detail Siswa</span>
                                    <span class="badge bg-info rounded-pill ms-1">Data Kelas</span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0 text-center">
                                <small class="text-muted">
                                    <i class="bi bi-arrow-right-circle me-1"></i> Klik untuk melihat
                                </small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- LAPORAN ABSENSI -->
                <div class="col-md-4 mb-4">
                    <a href="{{ route('admin.laporan.absensi') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="icon-wrapper mb-3" 
                                     style="width: 70px; height: 70px; margin: 0 auto; background: linear-gradient(135deg, #2ecc71, #27ae60); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-calendar-check text-white" style="font-size: 32px;"></i>
                                </div>
                                <h4 class="card-title text-success mb-2">Laporan Absensi</h4>
                                <p class="card-text text-muted">Rekap kehadiran siswa per bulan dengan persentase kehadiran</p>
                                <div class="mt-3">
                                    <span class="badge bg-success rounded-pill">Hadir/Izin</span>
                                    <span class="badge bg-warning rounded-pill ms-1">Sakit</span>
                                    <span class="badge bg-danger rounded-pill ms-1">Alpha</span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0 text-center">
                                <small class="text-muted">
                                    <i class="bi bi-arrow-right-circle me-1"></i> Klik untuk melihat
                                </small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- LAPORAN NILAI -->
                <div class="col-md-4 mb-4">
                    <a href="{{ route('admin.laporan.nilai') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="icon-wrapper mb-3" 
                                     style="width: 70px; height: 70px; margin: 0 auto; background: linear-gradient(135deg, #9b59b6, #8e44ad); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-clipboard-data text-white" style="font-size: 32px;"></i>
                                </div>
                                <h4 class="card-title text-info mb-2">Laporan Nilai</h4>
                                <p class="card-text text-muted">Rekap nilai siswa per mata pelajaran dan semester</p>
                                <div class="mt-3">
                                    <span class="badge bg-info rounded-pill">Nilai</span>
                                    <span class="badge bg-purple rounded-pill ms-1">Raport</span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0 text-center">
                                <small class="text-muted">
                                    <i class="bi bi-arrow-right-circle me-1"></i> Klik untuk melihat
                                </small>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- INFO TAMBAHAN -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="alert alert-info border-0 shadow-sm">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="bi bi-info-circle-fill" style="font-size: 24px;"></i>
                            </div>
                            <div>
                                <h5 class="alert-heading">Informasi Laporan</h5>
                                <p class="mb-0">Semua laporan dapat dicetak dalam format PDF. Pastikan data yang akan dicetak sudah sesuai dengan filter yang diinginkan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-footer bg-white text-center">
            <div class="row align-items-center">
                <div class="col-md-6 text-start">
                    <small class="text-muted">
                        <i class="bi bi-clock-history me-1"></i> Terakhir update: {{ date('d/m/Y H:i') }}
                    </small>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="mt-5 pt-4 border-top text-center">
        <p class="text-muted small">
            Sistem Informasi Akademik Sekolah (SIMAS) v2.0 | Hak Cipta © 2025 SMAN 1 Bangun Negeri
            <br>
            <span class="text-primary">Laporan ini digenerate otomatis oleh sistem</span>
        </p>
    </div>
</div>

<!-- STYLE TAMBAHAN -->
<style>
    .logo-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #3498db, #2c3e50);
        border-radius: 10px;
        color: white;
        font-weight: bold;
    }
    
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
    
    .icon-wrapper {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover .icon-wrapper {
        transform: scale(1.1);
    }
    
    .bg-purple {
        background-color: #9b59b6 !important;
    }
    
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
    
    .alert {
        border-radius: 10px;
    }
    
    .btn-outline-primary:hover {
        background: linear-gradient(to right, #3498db, #2980b9);
        color: white;
        border: none;
    }
</style>
@endsection
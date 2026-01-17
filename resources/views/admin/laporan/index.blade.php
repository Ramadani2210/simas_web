@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Laporan Sistem</h1>
    <p>Pilih jenis laporan yang ingin dilihat:</p>

    <div class="row">
        <div class="col-md-4 mb-4">
            <a href="{{ route('admin.laporan.siswa') }}" class="text-decoration-none">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Laporan Data Siswa</h5>
                        <p class="card-text">Rekap seluruh data siswa beserta kelasnya</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-4">
            <a href="{{ route('admin.laporan.absensi') }}" class="text-decoration-none">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Laporan Absensi</h5>
                        <p class="card-text">Rekap kehadiran siswa per bulan</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-4">
            <a href="{{ route('admin.laporan.nilai') }}" class="text-decoration-none">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">Laporan Nilai</h5>
                        <p class="card-text">Rekap nilai siswa per mata pelajaran</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Laporan Kehadiran Semester Siswa</h1>

    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-6">
                <select name="siswa_id" class="form-select">
                    <option value="">Semua Siswa</option>
                    @foreach($siswaList as $s)
                        <option value="{{ $s->id_siswa }}" {{ request('siswa_id') == $s->id_siswa ? 'selected' : '' }}>
                            {{ $s->nama_siswa }} (NIS: {{ $s->nis }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.laporan.siswa.pdf') . (request()->getQueryString() ? '?' . request()->getQueryString() : '') }}" 
                   class="btn btn-danger ms-2" target="_blank">
                    <i class="bi bi-file-earmark-pdf"></i> Export ke PDF
                </a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpha</th>
                        <th>Persentase Kehadiran</th>
                        <th>Catatan</th>
                        <th>Tanggal Generate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $no => $lap)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>{{ $lap->siswa->nama_siswa ?? '-' }}</td>
                        <td>{{ $lap->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $lap->jumlah_hadir }}</td>
                        <td>{{ $lap->jumlah_izin }}</td>
                        <td>{{ $lap->jumlah_sakit }}</td>
                        <td>{{ $lap->jumlah_alpha }}</td>
                        <td>{{ $lap->persentase_kehadiran }}%</td>
                        <td>{{ $lap->catatan ?? '-' }}</td>
                        <td>{{ $lap->tanggal_generate ? \Carbon\Carbon::parse($lap->tanggal_generate)->format('d/m/Y') : '-' }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">Belum ada data laporan kehadiran semester</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
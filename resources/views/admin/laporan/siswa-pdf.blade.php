<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran Semester - SIMAS</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 18pt; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SIMAS - Laporan Kehadiran Semester Siswa</h1>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpha</th>
                <th>Persentase</th>
                <th>Catatan</th>
                <th>Tanggal Generate</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $no => $lap)
                <tr>
                    <td>{{ $no + 1 }}</td>
                    <td style="text-align: left;">{{ $lap->siswa->nama_siswa ?? '-' }}</td>
                    <td>{{ $lap->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $lap->jumlah_hadir }}</td>
                    <td>{{ $lap->jumlah_izin }}</td>
                    <td>{{ $lap->jumlah_sakit }}</td>
                    <td>{{ $lap->jumlah_alpha }}</td>
                    <td>{{ $lap->persentase_kehadiran }}%</td>
                    <td style="text-align: left;">{{ $lap->catatan ?? '-' }}</td>
                    <td>{{ $lap->tanggal_generate ? \Carbon\Carbon::parse($lap->tanggal_generate)->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="10" style="text-align: center;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
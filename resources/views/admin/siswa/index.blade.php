<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIMAS</title>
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
            background: linear-gradient(135deg, #4F46E5 0%, #6366F1 100%);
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

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            transition: all 0.3s;
        }

        .navbar a:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 1800px;
            margin: 30px auto;
            padding: 0 30px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-section h2 {
            color: #1F2937;
            font-size: 1.8em;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #4F46E5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338CA;
            transform: translateY(-2px);
        }

        .btn-warning {
            background: #F59E0B;
            color: white;
            padding: 8px 16px;
            font-size: 0.9em;
        }

        .btn-warning:hover {
            background: #D97706;
        }

        .btn-danger {
            background: #EF4444;
            color: white;
            padding: 8px 16px;
            font-size: 0.9em;
        }

        .btn-danger:hover {
            background: #DC2626;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border-left: 4px solid #10B981;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 25px;
            background: #F9FAFB;
            border-bottom: 1px solid #E5E7EB;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            color: #1F2937;
            font-size: 1.2em;
        }

        .search-box {
            padding: 8px 15px;
            border: 2px solid #E5E7EB;
            border-radius: 8px;
            font-size: 0.95em;
            width: 300px;
        }

        .search-box:focus {
            outline: none;
            border-color: #4F46E5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #F9FAFB;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #E5E7EB;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #F3F4F6;
            color: #4B5563;
        }

        tbody tr:hover {
            background: #F9FAFB;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .badge-primary {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .badge-success {
            background: #D1FAE5;
            color: #065F46;
        }

        .badge-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .badge-info {
            background: #E0F2FE;
            color: #0369A1;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #9CA3AF;
        }

        .no-data-icon {
            font-size: 4em;
            margin-bottom: 15px;
        }

        .alamat-cell {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .alamat-cell:hover {
            white-space: normal;
            overflow: visible;
            position: relative;
            z-index: 10;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 10px;
            border-radius: 5px;
            max-width: none;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            padding: 20px;
            gap: 5px;
        }

        .pagination a, .pagination span {
            padding: 8px 15px;
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            text-decoration: none;
            color: #4B5563;
        }

        .pagination a:hover {
            background: #4F46E5;
            color: white;
            border-color: #4F46E5;
        }

        .pagination .active {
            background: #4F46E5;
            color: white;
            border-color: #4F46E5;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>👨‍🎓 SIMAS - Data Siswa</h1>
        <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="header-section">
            <h2>📚 Manajemen Data Siswa</h2>
            <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
                ➕ Tambah Siswa Baru
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3>Daftar Siswa (Total: {{ $siswa->total() }} siswa)</h3>
                <input type="text" class="search-box" placeholder="🔍 Cari siswa..." id="searchInput" onkeyup="searchTable()">
            </div>

            @if($siswa->count() > 0)
                <div style="overflow-x: auto;">
                    <table id="siswaTable">
                        <thead>
                            <tr>
                                <th width="40">No</th>
                                <th width="100">NIS</th>
                                <th width="150">Nama Siswa</th>
                                <th width="100">Jenis Kelamin</th>
                                <th width="120">Tempat, Tanggal Lahir</th>
                                <th width="120">Kelas</th>
                                <th width="200">Alamat</th> <!-- KOLOM BARU -->
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($siswa as $index => $s)
                                <tr>
                                    <td>{{ ($siswa->currentPage() - 1) * $siswa->perPage() + $index + 1 }}</td>
                                    <td><span class="badge badge-primary">{{ $s->nis }}</span></td>
                                    <td><strong>{{ $s->nama_siswa }}</strong></td>
                                    <td>
                                        @if($s->jenis_kelamin == 'L')
                                            <span class="badge badge-primary">👦 Laki-laki</span>
                                        @else
                                            <span class="badge badge-danger">👧 Perempuan</span>
                                        @endif
                                    </td>
                                    <td>{{ $s->tempat_lahir }}, {{ $s->tgl_lahir ? \Carbon\Carbon::parse($s->tgl_lahir)->format('d/m/Y') : '-' }}</td>
                                    <td>
                                        @if($s->kelas)
                                            <span class="badge badge-success">{{ $s->kelas->nama_kelas }}</span>
                                        @else
                                            <span class="badge" style="background: #F3F4F6; color: #6B7280;">Belum ada kelas</span>
                                        @endif
                                    </td>
                                    <td class="alamat-cell" title="{{ $s->alamat ?? '-' }}">
                                        @if($s->alamat)
                                            <span class="badge badge-info">
                                                📍 {{ Str::limit($s->alamat, 30) }}
                                            </span>
                                        @else
                                            <span class="badge" style="background: #F3F4F6; color: #6B7280;">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.siswa.edit', $s->id_siswa) }}" class="btn btn-warning" title="Edit data siswa">
                                                ✏️ Edit
                                            </a>
                                            <form action="{{ route('admin.siswa.destroy', $s->id_siswa) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus siswa {{ $s->nama_siswa }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Hapus data siswa">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($siswa->hasPages())
                    <div class="pagination">
                        {{ $siswa->links('pagination::simple-bootstrap-4') }}
                    </div>
                @endif
            @else
                <div class="no-data">
                    <div class="no-data-icon">📭</div>
                    <h3>Belum Ada Data Siswa</h3>
                    <p>Klik tombol "Tambah Siswa Baru" untuk menambahkan data</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('siswaTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let found = false;
                const td = tr[i].getElementsByTagName('td');
                
                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                tr[i].style.display = found ? '' : 'none';
            }
        }
    </script>
</body>
</html>
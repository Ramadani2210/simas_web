<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - SIMAS</title>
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
            max-width: 1400px;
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

        .btn-danger {
            background: #EF4444;
            color: white;
            padding: 8px 16px;
            font-size: 0.9em;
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

        .alert-danger {
            background: #FEE2E2;
            color: #991B1B;
            border-left: 4px solid #EF4444;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #4F46E5;
        }

        .stat-label {
            color: #6B7280;
            margin-top: 5px;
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
        }

        .card-header h3 {
            color: #1F2937;
            font-size: 1.2em;
        }

        .kelas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 25px;
        }

        .kelas-card {
            background: white;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s;
        }

        .kelas-card:hover {
            border-color: #4F46E5;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.1);
            transform: translateY(-3px);
        }

        .kelas-name {
            font-size: 1.5em;
            font-weight: bold;
            color: #1F2937;
            margin-bottom: 10px;
        }

        .kelas-info {
            color: #6B7280;
            margin-bottom: 15px;
        }

        .kelas-stats {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            padding: 10px;
            background: #F9FAFB;
            border-radius: 8px;
        }

        .kelas-stat {
            flex: 1;
            text-align: center;
        }

        .kelas-stat-number {
            font-size: 1.5em;
            font-weight: bold;
            color: #4F46E5;
        }

        .kelas-stat-label {
            font-size: 0.85em;
            color: #6B7280;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: 500;
            display: inline-block;
        }

        .badge-ipa {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .badge-ips {
            background: #FEF3C7;
            color: #92400E;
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
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🏫 SIMAS - Data Kelas</h1>
        <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="header-section">
            <h2>📚 Manajemen Data Kelas</h2>
            <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
                ➕ Tambah Kelas Baru
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->has('error'))
            <div class="alert alert-danger">
                ⚠️ {{ $errors->first('error') }}
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $kelas->count() }}</div>
                <div class="stat-label">Total Kelas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $kelas->where('jurusan', 'IPA')->count() }}</div>
                <div class="stat-label">Kelas IPA</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $kelas->where('jurusan', 'IPS')->count() }}</div>
                <div class="stat-label">Kelas IPS</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $kelas->sum(function($k) { return $k->siswa()->count(); }) }}</div>
                <div class="stat-label">Total Siswa</div>
            </div>
        </div>

        @if($kelas->count() > 0)
            @php
                $kelasByTingkat = $kelas->groupBy('tingkat');
            @endphp

            @foreach($kelasByTingkat as $tingkat => $kelasGroup)
                <div class="card" style="margin-bottom: 30px;">
                    <div class="card-header">
                        <h3>
                            @if($tingkat == 1) Kelas X
                            @elseif($tingkat == 2) Kelas XI
                            @else Kelas XII
                            @endif
                            ({{ $kelasGroup->count() }} kelas)
                        </h3>
                    </div>
                    
                    <div class="kelas-grid">
                        @foreach($kelasGroup->sortBy('jurusan')->sortBy('rombel') as $k)
                            <div class="kelas-card">
                                <div class="kelas-name">{{ $k->nama_kelas }}</div>
                                
                                <div class="kelas-info">
                                    <span class="badge badge-{{ strtolower($k->jurusan) }}">{{ $k->jurusan }}</span>
                                    <br>
                                    <small>{{ $k->tahunAjaran->tahun }} - {{ $k->tahunAjaran->semester }}</small>
                                </div>

                                <div class="kelas-stats">
                                    <div class="kelas-stat">
                                        <div class="kelas-stat-number">{{ $k->siswa()->count() }}</div>
                                        <div class="kelas-stat-label">Siswa</div>
                                    </div>
                                </div>

                                <div class="action-buttons">
                                    <a href="{{ route('admin.kelas.edit', $k->id_kelas) }}" class="btn btn-warning">✏️ Edit</a>
                                    <form action="{{ route('admin.kelas.destroy', $k->id_kelas) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus kelas {{ $k->nama_kelas }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">🗑️</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @else
            <div class="card">
                <div class="no-data">
                    <div style="font-size: 4em; margin-bottom: 15px;">📭</div>
                    <h3>Belum Ada Data Kelas</h3>
                    <p>Klik tombol "Tambah Kelas Baru" untuk menambahkan data</p>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
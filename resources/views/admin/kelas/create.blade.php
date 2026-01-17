<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas - SIMAS</title>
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

        .container {
            max-width: 700px;
            margin: 30px auto;
            padding: 0 30px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 40px;
        }

        .card h2 {
            color: #1F2937;
            margin-bottom: 10px;
            font-size: 1.8em;
        }

        .info-box {
            background: #EEF2FF;
            border-left: 4px solid #4F46E5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .info-box strong {
            color: #4F46E5;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #374151;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-group label span {
            color: #EF4444;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #E5E7EB;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-control.error {
            border-color: #EF4444;
        }

        .error-message {
            color: #EF4444;
            font-size: 0.85em;
            margin-top: 5px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        select.form-control {
            cursor: pointer;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 500;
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

        .btn-secondary {
            background: #6B7280;
            color: white;
            text-decoration: none;
            display: inline-block;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: #FEE2E2;
            color: #991B1B;
            border-left: 4px solid #EF4444;
        }

        .preview-box {
            background: #F9FAFB;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border: 2px dashed #E5E7EB;
        }

        .preview-label {
            font-size: 0.9em;
            color: #6B7280;
            margin-bottom: 8px;
        }

        .preview-name {
            font-size: 2em;
            font-weight: bold;
            color: #4F46E5;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>➕ Tambah Kelas Baru</h1>
        <a href="{{ route('admin.kelas.index') }}">← Kembali</a>
    </div>

    <div class="container">
        <div class="card">
            <h2>📝 Form Tambah Kelas</h2>
            
            <div class="info-box">
                <strong>ℹ️ Info:</strong> Nama kelas akan di-generate otomatis berdasarkan Tingkat, Jurusan, dan Rombel.
                <br>Contoh: X-IPA-A, XI-IPS-B, XII-IPA-C
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>⚠️ Terjadi kesalahan:</strong>
                    <ul style="margin-top: 10px; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.kelas.store') }}" method="POST" id="kelasForm">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="tingkat">Tingkat <span>*</span></label>
                        <select 
                            id="tingkat" 
                            name="tingkat" 
                            class="form-control @error('tingkat') error @enderror"
                            required
                            onchange="updatePreview()"
                        >
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="1" {{ old('tingkat') == '1' ? 'selected' : '' }}>X (10)</option>
                            <option value="2" {{ old('tingkat') == '2' ? 'selected' : '' }}>XI (11)</option>
                            <option value="3" {{ old('tingkat') == '3' ? 'selected' : '' }}>XII (12)</option>
                        </select>
                        @error('tingkat')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="jurusan">Jurusan <span>*</span></label>
                        <select 
                            id="jurusan" 
                            name="jurusan" 
                            class="form-control @error('jurusan') error @enderror"
                            required
                            onchange="updatePreview()"
                        >
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="IPA" {{ old('jurusan') == 'IPA' ? 'selected' : '' }}>IPA</option>
                            <option value="IPS" {{ old('jurusan') == 'IPS' ? 'selected' : '' }}>IPS</option>
                        </select>
                        @error('jurusan')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="rombel">Rombel <span>*</span></label>
                        <select 
                            id="rombel" 
                            name="rombel" 
                            class="form-control @error('rombel') error @enderror"
                            required
                            onchange="updatePreview()"
                        >
                            <option value="">-- Pilih Rombel --</option>
                            <option value="A" {{ old('rombel') == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('rombel') == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ old('rombel') == 'C' ? 'selected' : '' }}>C</option>
                            <option value="D" {{ old('rombel') == 'D' ? 'selected' : '' }}>D</option>
                            <option value="E" {{ old('rombel') == 'E' ? 'selected' : '' }}>E</option>
                            <option value="F" {{ old('rombel') == 'F' ? 'selected' : '' }}>F</option>
                        </select>
                        @error('rombel')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="id_ta">Tahun Ajaran <span>*</span></label>
                    <select 
                        id="id_ta" 
                        name="id_ta" 
                        class="form-control @error('id_ta') error @enderror"
                        required
                    >
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id_ta }}" {{ old('id_ta') == $ta->id_ta ? 'selected' : '' }}>
                                {{ $ta->tahun }} - {{ $ta->semester ?? 'Semester ' . $ta->semester }}
                                @if($ta->status_aktif) (Aktif) @endif
                            </option>
                        @endforeach
                    </select>
                    @error('id_ta')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="preview-box" id="previewBox" style="display: none;">
                    <div class="preview-label">Preview Nama Kelas:</div>
                    <div class="preview-name" id="previewName">-</div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">💾 Simpan Kelas</button>
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updatePreview() {
            const tingkat = document.getElementById('tingkat').value;
            const jurusan = document.getElementById('jurusan').value;
            const rombel = document.getElementById('rombel').value;
            
            if (tingkat && jurusan && rombel) {
                const tingkatMap = {'1': 'X', '2': 'XI', '3': 'XII'};
                const namaKelas = tingkatMap[tingkat] + '-' + jurusan + '-' + rombel;
                
                document.getElementById('previewName').textContent = namaKelas;
                document.getElementById('previewBox').style.display = 'block';
            } else {
                document.getElementById('previewBox').style.display = 'none';
                document.getElementById('previewName').textContent = '-';
            }
        }

        // Update preview saat halaman dimuat (untuk old input setelah validasi gagal)
        window.addEventListener('DOMContentLoaded', function() {
            updatePreview();
        });
    </script>
</body>
</html>
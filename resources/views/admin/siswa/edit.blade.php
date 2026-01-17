<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - SIMAS</title>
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
            max-width: 800px;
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
            margin-bottom: 30px;
            font-size: 1.8em;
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
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        select.form-control {
            cursor: pointer;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .radio-item input[type="radio"] {
            width: 18px;
            height: 18px;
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

        .btn-secondary:hover {
            background: #4B5563;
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
    </style>
</head>
<body>
    <div class="navbar">
        <h1>✏️ Edit Data Siswa</h1>
        <a href="{{ route('admin.siswa.index') }}">← Kembali</a>
    </div>

    <div class="container">
        <div class="card">
            <h2>📝 Edit Data: {{ $siswa->nama_siswa }}</h2>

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

            <form action="{{ route('admin.siswa.update', $siswa->id_siswa) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label for="nis">NIS <span>*</span></label>
                        <input 
                            type="text" 
                            id="nis" 
                            name="nis" 
                            class="form-control @error('nis') error @enderror" 
                            value="{{ old('nis', $siswa->nis) }}"
                            placeholder="Contoh: 1234567890"
                            required
                        >
                        @error('nis')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama_siswa">Nama Lengkap <span>*</span></label>
                        <input 
                            type="text" 
                            id="nama_siswa" 
                            name="nama_siswa" 
                            class="form-control @error('nama_siswa') error @enderror"
                            value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                            placeholder="Contoh: Ahmad Maulana"
                            required
                        >
                        @error('nama_siswa')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin <span>*</span></label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input 
                                type="radio" 
                                id="laki" 
                                name="jenis_kelamin" 
                                value="L" 
                                {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'checked' : '' }}
                                required
                            >
                            <label for="laki" style="margin: 0;">👦 Laki-laki</label>
                        </div>
                        <div class="radio-item">
                            <input 
                                type="radio" 
                                id="perempuan" 
                                name="jenis_kelamin" 
                                value="P"
                                {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'checked' : '' }}
                                required
                            >
                            <label for="perempuan" style="margin: 0;">👧 Perempuan</label>
                        </div>
                    </div>
                    @error('jenis_kelamin')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tempat_lahir">Tempat Lahir <span>*</span></label>
                        <input 
                            type="text" 
                            id="tempat_lahir" 
                            name="tempat_lahir" 
                            class="form-control @error('tempat_lahir') error @enderror"
                            value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}"
                            placeholder="Contoh: Jakarta"
                            required
                        >
                        @error('tempat_lahir')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tgl_lahir">Tanggal Lahir <span>*</span></label>
                        <input 
                            type="date" 
                            id="tgl_lahir" 
                            name="tgl_lahir" 
                            class="form-control @error('tgl_lahir') error @enderror"
                            value="{{ old('tgl_lahir', $siswa->tgl_lahir->format('Y-m-d')) }}"
                            required
                        >
                        @error('tgl_lahir')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="id_kelas">Kelas</label>
                    <select id="id_kelas" name="id_kelas" class="form-control">
                        <option value="">-- Pilih Kelas (Opsional) --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id_kelas }}" {{ old('id_kelas', $siswa->id_kelas) == $k->id_kelas ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} ({{ $k->tahunAjaran->tahun }} - {{ $k->tahunAjaran->semester }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_kelas')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap</label>
                    <textarea 
                        id="alamat" 
                        name="alamat" 
                        class="form-control"
                        placeholder="Masukkan alamat lengkap siswa (opsional)"
                    >{{ old('alamat', $siswa->alamat) }}</textarea>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">💾 Update Data</button>
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
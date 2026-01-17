<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Buat user admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@simas.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Buat beberapa guru
        $guru1 = Guru::create([
            'nip' => '198501012010011001',
            'nama_guru' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '1985-01-01',
            'alamat' => 'Jl. Merdeka No. 1',
            'no_telepon' => '081234567890',
            'email' => 'budi@guru.com'
        ]);

        $guru2 = Guru::create([
            'nip' => '198602022011012001',
            'nama_guru' => 'Siti Nurhaliza',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '1986-02-02',
            'alamat' => 'Jl. Kemerdekaan No. 2',
            'no_telepon' => '081234567891',
            'email' => 'siti@guru.com'
        ]);

        // Buat beberapa kelas
        $kelas1 = Kelas::create([
            'nama_kelas' => 'X IPA 1',
            'tingkat' => '10',
            'jurusan' => 'IPA',
            'wali_kelas_id' => $guru1->id
        ]);

        $kelas2 = Kelas::create([
            'nama_kelas' => 'XI IPS 1',
            'tingkat' => '11',
            'jurusan' => 'IPS',
            'wali_kelas_id' => $guru2->id
        ]);

        // Buat beberapa siswa
        Siswa::create([
            'nis' => '2024001',
            'nama' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2008-05-15',
            'alamat' => 'Jl. Sudirman No. 10',
            'no_telepon' => '081234567892',
            'email' => 'ahmad@siswa.com',
            'kelas_id' => $kelas1->id
        ]);

        Siswa::create([
            'nis' => '2024002',
            'nama' => 'Dewi Sartika',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2008-06-20',
            'alamat' => 'Jl. Gatot Subroto No. 15',
            'no_telepon' => '081234567893',
            'email' => 'dewi@siswa.com',
            'kelas_id' => $kelas1->id
        ]);

        // Buat beberapa mata pelajaran
        MataPelajaran::create([
            'kode_mapel' => 'MTK01',
            'nama_mapel' => 'Matematika',
            'guru_id' => $guru1->id,
            'deskripsi' => 'Mata pelajaran Matematika'
        ]);

        MataPelajaran::create([
            'kode_mapel' => 'BIN01',
            'nama_mapel' => 'Bahasa Indonesia',
            'guru_id' => $guru2->id,
            'deskripsi' => 'Mata pelajaran Bahasa Indonesia'
        ]);
    }
}
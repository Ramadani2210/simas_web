<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';

    // Matikan timestamps karena tabel tidak punya kolom created_at & updated_at
    public $timestamps = false;

    protected $fillable = [
        'nis',
        'nama_siswa',
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'alamat',
        'id_kelas',
        // tambahkan kolom lain kalau ada, misal 'no_telepon', 'email', 'foto'
    ];

    // Tambahkan ini untuk meng-cast kolom tanggal menjadi objek Carbon
    protected $casts = [
        'tgl_lahir' => 'date',  // atau 'datetime' kalau kolomnya punya waktu (jam:menit:detik)
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanSemester extends Model
{
    protected $table = 'laporan_semester';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_siswa', 'id_ta', 'jumlah_hadir', 'jumlah_izin', 'jumlah_sakit',
        'jumlah_alpha', 'persentase_kehadiran', 'catatan', 'tanggal_generate'
    ];

    // Relasi ke Siswa - WAJIB pakai ownerKey 'id_siswa'
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
        // foreignKey: id_siswa (di laporan_semester)
        // ownerKey: id_siswa (primary key di tabel siswa)
    }

    // Relasi ke kelas (lewat siswa)
    public function kelas()
    {
        return $this->hasOneThrough(Kelas::class, Siswa::class, 'id_siswa', 'id_kelas', 'id_siswa', 'id_kelas');
    }
}
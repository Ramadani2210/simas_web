<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mengajar extends Model
{
    protected $table = 'mengajar';
    protected $primaryKey = 'id_mengajar';
    public $timestamps = false;

    protected $fillable = [
        'id_guru',
        'id_kelas',
        'id_mapel'
    ];

    // Relasi ke Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    // Relasi ke MataPelajaran
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }

    // Relasi ke Jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_mengajar', 'id_mengajar');
    }

    // Relasi ke Nilai
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'id_mengajar', 'id_mengajar');
    }

    // Method untuk get info lengkap
    public function getInfoLengkap()
    {
        return "{$this->guru->nama_guru} - {$this->mataPelajaran->nama_mapel} - Kelas {$this->kelas->nama_kelas}";
    }
}
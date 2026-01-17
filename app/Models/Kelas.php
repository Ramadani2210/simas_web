<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    public $timestamps = false;

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'id_ta'
    ];

    // Relasi ke siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_kelas', 'id_kelas');
    }

    // Relasi ke tahun ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'id_ta', 'id_ta');
    }

    // Relasi ke wali kelas
    public function waliKelas()
    {
        return $this->hasMany(WaliKelas::class, 'id_kelas', 'id_kelas');
    }

    // Relasi ke mengajar
    public function mengajar()
    {
        return $this->hasMany(Mengajar::class, 'id_kelas', 'id_kelas');
    }
}
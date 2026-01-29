<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';
    protected $primaryKey = 'id_nilai'; // <-- PENTING: Set primary key
    public $timestamps = false; // Jika tidak ada created_at dan updated_at

    protected $fillable = [
        'id_mengajar',
        'id_siswa',
        'id_ta',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir'
    ];

    // Relasi ke Mengajar
    public function mengajar()
    {
        return $this->belongsTo(Mengajar::class, 'id_mengajar', 'id_mengajar');
    }

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id');
    }

    // Relasi ke Tahun Ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'id_ta', 'id_ta');
    }
}
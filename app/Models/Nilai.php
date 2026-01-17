<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'id_nilai';
    public $timestamps = false;

    protected $fillable = [
        'id_mengajar',
        'id_siswa',
        'id_ta',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir'
    ];

    protected $casts = [
        'nilai_tugas' => 'decimal:2',
        'nilai_uts' => 'decimal:2',
        'nilai_uas' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
    ];

    // Relasi ke Mengajar
    public function mengajar()
    {
        return $this->belongsTo(Mengajar::class, 'id_mengajar', 'id_mengajar');
    }

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    // Relasi ke TahunAjaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'id_ta', 'id_ta');
    }

    // Method untuk hitung nilai akhir manual
    public function hitungNilaiAkhir()
    {
        if ($this->nilai_tugas && $this->nilai_uts && $this->nilai_uas) {
            return round(
                ($this->nilai_tugas * 0.4) + 
                ($this->nilai_uts * 0.3) + 
                ($this->nilai_uas * 0.3), 
                2
            );
        }
        return null;
    }

    // Method untuk hitung semua nilai akhir menggunakan Stored Procedure
    public static function hitungSemuaNilaiAkhir($id_mengajar, $id_ta)
    {
        DB::statement('CALL HitungSemuaNilaiAkhir(?, ?)', [$id_mengajar, $id_ta]);
    }

    // Method untuk cek apakah nilai di bawah KKM
    public function isBelowKKM()
    {
        $mapel = $this->mengajar->mataPelajaran;
        
        if (!$this->nilai_akhir) {
            return false;
        }
        
        return $this->nilai_akhir < $mapel->kkm;
    }

    // Method untuk get status nilai
    public function getStatus()
    {
        if (!$this->nilai_akhir) {
            return 'Belum Lengkap';
        }
        
        return $this->isBelowKKM() ? 'Di Bawah KKM' : 'Tuntas';
    }

    // Method untuk get badge class
    public function getBadgeClass()
    {
        if (!$this->nilai_akhir) {
            return 'secondary';
        }
        
        return $this->isBelowKKM() ? 'danger' : 'success';
    }
}
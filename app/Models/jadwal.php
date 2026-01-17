<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false;

    protected $fillable = [
        'id_mengajar',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruang'
    ];

    // Relasi ke Mengajar
    public function mengajar()
    {
        return $this->belongsTo(Mengajar::class, 'id_mengajar', 'id_mengajar');
    }

    // Relasi ke Absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_jadwal', 'id_jadwal');
    }

    // Method untuk get jam format
    public function getJamFormat()
    {
        return substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5);
    }

    // Scope untuk jadwal hari ini
    public function scopeHariIni($query)
    {
        $hari = [
            'Sunday' => '',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => ''
        ];

        $hariIni = $hari[date('l')];
        
        if ($hariIni) {
            return $query->where('hari', $hariIni);
        }
        
        return $query->whereRaw('1 = 0'); // Return empty jika weekend
    }
}
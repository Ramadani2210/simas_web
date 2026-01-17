<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapor extends Model
{
    protected $table = 'rapor';
    protected $primaryKey = 'id_rapor';
    public $timestamps = false;

    protected $fillable = [
        'id_siswa',
        'id_ta',
        'tanggal_generate',
        'status'
    ];

    protected $casts = [
        'tanggal_generate' => 'datetime',
    ];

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

    // Method untuk cek apakah rapor sudah final
    public function isFinal()
    {
        return $this->status === 'Final';
    }

    // Method untuk set rapor menjadi final
    public function setFinal()
    {
        $this->update(['status' => 'Final']);
    }

    // Method untuk get badge class
    public function getBadgeClass()
    {
        return $this->isFinal() ? 'success' : 'warning';
    }
}
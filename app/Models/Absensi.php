<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id_absen';
    public $timestamps = false;

    protected $fillable = [
        'id_jadwal',
        'id_siswa',
        'tanggal',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi ke Jadwal
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    // Method untuk get status lengkap
    public function getStatusLengkap()
    {
        $statusMap = [
            'H' => 'Hadir',
            'I' => 'Izin',
            'S' => 'Sakit',
            'A' => 'Alpha'
        ];

        return $statusMap[$this->status] ?? 'Unknown';
    }

    // Method untuk get badge class berdasarkan status
    public function getBadgeClass()
    {
        $badgeMap = [
            'H' => 'success',  // Hijau
            'I' => 'warning',  // Orange
            'S' => 'info',     // Biru
            'A' => 'danger'    // Merah
        ];

        return $badgeMap[$this->status] ?? 'secondary';
    }

    // Method untuk get color hex
    public function getColorHex()
    {
        $colorMap = [
            'H' => '#10B981',
            'I' => '#F59E0B',
            'S' => '#3B82F6',
            'A' => '#EF4444'
        ];

        return $colorMap[$this->status] ?? '#6B7280';
    }

    // Scope untuk filter by bulan
    public function scopeByBulan($query, $bulan, $tahun)
    {
        return $query->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun);
    }

    // Scope untuk filter by tahun
    public function scopeByTahun($query, $tahun)
    {
        return $query->whereYear('tanggal', $tahun);
    }
}
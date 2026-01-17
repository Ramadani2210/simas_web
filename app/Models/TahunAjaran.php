<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajaran';
    protected $primaryKey = 'id_ta';
    public $timestamps = false;

    protected $fillable = [
        'tahun',
        'semester',
        'status_aktif'
    ];

    // Relasi ke kelas
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'id_ta', 'id_ta');
    }
}
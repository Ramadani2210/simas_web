<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';
    protected $primaryKey = 'id_mapel';
    public $timestamps = false;

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'kkm'
    ];

    // Relasi ke mengajar
    public function mengajar()
    {
        return $this->hasMany(Mengajar::class, 'id_mapel', 'id_mapel');
    }
}
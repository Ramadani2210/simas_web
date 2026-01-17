<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';
    protected $primaryKey = 'id_guru';
    public $timestamps = false;

    protected $fillable = [
        'nama_guru',
        'NIP',
        'email',
        'password'
    ];

    protected $hidden = [
        'password'
    ];

    // Relasi ke mengajar
    public function mengajar()
    {
        return $this->hasMany(Mengajar::class, 'id_guru', 'id_guru');
    }

    // Relasi ke wali kelas
    public function waliKelas()
    {
        return $this->hasMany(WaliKelas::class, 'id_guru', 'id_guru');
    }
}
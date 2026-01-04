<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Tambahkan baris di bawah ini
    protected $fillable = ['nim', 'nama', 'angkatan', 'prodi_id', 'foto'];

    // Relasi ke Prodi (Level 2)
    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }
}
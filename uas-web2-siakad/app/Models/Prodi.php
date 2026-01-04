<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    // Tambahkan di sini
    public function mahasiswas() 
    {
        return $this->hasMany(Mahasiswa::class);
    }
}
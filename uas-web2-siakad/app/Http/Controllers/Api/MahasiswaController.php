<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('prodi')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar Mahasiswa PMB',
            'data'    => $mahasiswas
        ], 200);
    }
}
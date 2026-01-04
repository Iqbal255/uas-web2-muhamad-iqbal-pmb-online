<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route; // Cukup satu saja di sini
use App\Http\Controllers\Api\MahasiswaController;

// Hapus baris use Route yang kedua di sini

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Tambahkan rute API Anda di bawah sini
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController; // Pastikan ini di-import
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalMahasiswa = \App\Models\Mahasiswa::count();
    $perProdi = \App\Models\Mahasiswa::select('prodi_id', \DB::raw('count(*) as total'))
                ->with('prodi')
                ->groupBy('prodi_id')
                ->get();

    return view('dashboard', compact('totalMahasiswa', 'perProdi'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Semua route di dalam grup ini memerlukan login (middleware auth)
Route::middleware('auth')->group(function () {
    
    // Route Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('export-mahasiswa', [MahasiswaController::class, 'export'])->name('mahasiswa.export');

    // Tahap 3: Implementasi Middleware untuk CRUD Mahasiswa (PMB Online)
    // Resource ini mencakup index, create, store, edit, update, dan destroy
    Route::resource('mahasiswa', MahasiswaController::class);

    //untuk mencetak sebagai pdf
    Route::get('mahasiswa/cetak/{id}', [MahasiswaController::class, 'cetak_pdf'])->name('mahasiswa.cetak');
});

require __DIR__.'/auth.php';
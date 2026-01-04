<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void 
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->unique(); // Field NIM sesuai target [cite: 14]
            $table->string('nama'); // Field Nama sesuai target [cite: 14]
            $table->string('angkatan'); // Field Angkatan sesuai target [cite: 14]
            $table->foreignId('prodi_id')->constrained('prodis'); // Relasi ke tabel prodi 
            $table->string('foto')->nullable(); // Persiapan upload foto [cite: 26]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};

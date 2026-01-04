<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Mengambil data untuk laporan excel [cite: 45]
        return Mahasiswa::with('prodi')->get()->map(function($mhs) {
            return [
                'nim' => $mhs->nim,
                'nama' => $mhs->nama,
                'prodi' => $mhs->prodi->nama_prodi ?? '-',
                'angkatan' => $mhs->angkatan,
            ];
        });
    }

    public function headings(): array
    {
        // Judul kolom di Excel [cite: 45]
        return ["NIM", "Nama Mahasiswa", "Program Studi", "Angkatan"];
    }
}
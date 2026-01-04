<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Exports\MahasiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    /**
     * Tampilkan Daftar Mahasiswa
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::with('prodi')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Form Tambah (Hanya Admin)
     */
    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak! Anda bukan Admin.');
        }

        $prodis = Prodi::all();
        return view('mahasiswa.create', compact('prodis'));
    }

    /**
     * Simpan Data Baru (Hanya Admin)
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return abort(403);
        }

        $request->validate([
        'nim' => 'required|numeric|digits_between:8,12|unique:mahasiswas,nim,' . ($id ?? ''),
        'nama' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/', // Hanya huruf dan spasi
        'angkatan' => 'required|digits:4|integer|min:2020|max:'.(date('Y')+1),
        'prodi_id' => 'required|exists:prodis,id',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:1024' // Maksimal 1MB untuk efisiensi storage
    ], [
        'nama.regex' => 'Nama mahasiswa tidak boleh mengandung angka atau simbol.',
        'nim.numeric' => 'NIM harus berupa angka.',
        'foto.max' => 'Ukuran foto terlalu besar, maksimal 1MB.'
    ]);

        $data = $request->all();

        // Perbaikan: Logika upload foto harus di dalam IF
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->storeAs('public/mahasiswa', $nama_file);
            $data['foto'] = $nama_file;
        }

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil didaftarkan!');
    }

    /**
     * Cetak Kartu PDF dengan QR Code
     */
    public function cetak_pdf($id)
    {
        $mhs = Mahasiswa::with('prodi')->findOrFail($id);
        
        // Generate QR Code berisi Nama & NIM
        $qrcode = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('Validasi PMB: ' . $mhs->nim . ' - ' . $mhs->nama));

        $pdf = Pdf::loadView('mahasiswa.cetak-kartu', compact('mhs', 'qrcode'));
        
        return $pdf->stream('Kartu-Pendaftaran-' . $mhs->nim . '.pdf');
    }

    /**
     * Form Edit (Hanya Admin)
     */
    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak!');
        }

        $mhs = Mahasiswa::findOrFail($id);
        $prodis = Prodi::all();
        return view('mahasiswa.edit', compact('mhs', 'prodis'));
    }

    /**
     * Update Data (Hanya Admin)
     */
    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return abort(403);
        }

        $mhs = Mahasiswa::findOrFail($id);

        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $id,
            'nama' => 'required',
            'angkatan' => 'required|numeric',
            'prodi_id' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($mhs->foto) {
                Storage::delete('public/mahasiswa/' . $mhs->foto);
            }
            
            $file = $request->file('foto');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->storeAs('public/mahasiswa', $nama_file);
            $data['foto'] = $nama_file;
        }

        $mhs->update($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    /**
     * Hapus Data (Hanya Admin)
     */
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return abort(403);
        }

        $mhs = Mahasiswa::findOrFail($id);
        
        if ($mhs->foto) {
            Storage::delete('public/mahasiswa/' . $mhs->foto);
        }

        $mhs->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    /**
     * Export Excel (Hanya Admin)
     */
    public function export() 
    {
        if (Auth::user()->role !== 'admin') {
            return abort(403);
        }
        
        return Excel::download(new MahasiswaExport, 'pendaftar-pmb.xlsx');
    }
}
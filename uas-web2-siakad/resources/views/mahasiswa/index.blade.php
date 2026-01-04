<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Calon Mahasiswa (PMB Online)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-4 flex gap-2">
                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('mahasiswa.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow transition">
                            + Tambah Pendaftar
                        </a>

                        <a href="{{ route('mahasiswa.export') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow transition">
                            Export Excel (.xlsx)
                        </a>
                    @endif
                </div>

                <table id="myTable" class="display min-w-full border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2">Foto</th>
                            <th class="px-4 py-2">NIM</th>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Prodi</th>
                            <th class="px-4 py-2">Angkatan</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($mahasiswas as $mhs)
                        <tr>
                            <td class="px-4 py-2 text-center">
                                @if($mhs->foto)
                                    <img src="{{ asset('storage/mahasiswa/'.$mhs->foto) }}" width="50" class="rounded shadow-sm border mx-auto">
                                @else
                                    <span class="text-gray-400 text-xs italic">No Photo</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 font-medium">{{ $mhs->nim }}</td>
                            <td class="px-4 py-2">{{ $mhs->nama }}</td>
                            <td class="px-4 py-2">{{ $mhs->prodi->nama_prodi ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $mhs->angkatan }}</td>
                            <td class="px-4 py-2 text-center">
                                <div class="flex justify-center items-center gap-2">
                                    
                                    {{-- Tombol PDF (Bisa diakses Admin & Mahasiswa) --}}
                                    <a href="{{ route('mahasiswa.cetak', $mhs->id) }}" target="_blank" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold transition">
                                        PDF
                                    </a>

                                    {{-- Tombol Edit & Hapus (Hanya Admin) --}}
                                    @if(auth()->user()->role == 'admin')
                                        <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs font-bold transition">
                                            EDIT
                                        </a>

                                        <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold transition" onclick="return confirm('Hapus data {{ $mhs->nama }}?')">
                                                HAPUS
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready( function () {
            $('#myTable').DataTable({
                responsive: true,
                language: {
                    search: "Cari Mahasiswa:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ pendaftar",
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
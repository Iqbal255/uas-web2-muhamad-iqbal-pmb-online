<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Pendaftar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('mahasiswa.update', $mhs->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2">NIM</label>
                        <input type="text" name="nim" value="{{ $mhs->nim }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2">Nama</label>
                        <input type="text" name="nama" value="{{ $mhs->nama }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2">Program Studi</label>
                        <select name="prodi_id" class="w-full border-gray-300 rounded shadow-sm" required>
                            @foreach($prodis as $prodi)
                                <option value="{{ $prodi->id }}" {{ $mhs->prodi_id == $prodi->id ? 'selected' : '' }}>
                                    {{ $prodi->nama_prodi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2">Angkatan</label>
                        <input type="number" name="angkatan" value="{{ $mhs->angkatan }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2">Foto Saat Ini</label>
                        @if($mhs->foto)
                            <img src="{{ asset('storage/mahasiswa/'.$mhs->foto) }}" width="100" class="mb-2 rounded border">
                        @endif
                        <input type="file" name="foto" class="w-full border-gray-300 rounded shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">*Kosongkan jika tidak ingin mengganti foto</p>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
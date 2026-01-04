<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Kartu Selamat Datang --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    Halo, <strong>{{ Auth::user()->name }}</strong>! Anda login sebagai <span class="badge bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs uppercase font-bold">{{ Auth::user()->role }}</span>
                </div>
            </div>

            {{-- Statistik (Hanya untuk Admin) --}}
            @if(Auth::user()->role == 'admin')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                    <h3 class="text-gray-500 text-sm font-medium uppercase">Total Pendaftar</h3>
                    <p class="text-3xl font-bold">{{ $totalMahasiswa }} Orang</p>
                </div>

                @foreach($perProdi as $item)
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                    <h3 class="text-gray-500 text-sm font-medium uppercase">{{ $item->prodi->nama_prodi }}</h3>
                    <p class="text-3xl font-bold">{{ $item->total }} Mahasiswa</p>
                </div>
                @endforeach
            </div>
            @else
            {{-- Tampilan untuk Mahasiswa --}}
            <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                <h3 class="text-blue-800 font-bold">Informasi Pendaftaran</h3>
                <p class="text-blue-600 mt-2">Pendaftaran Anda sedang diproses. Silakan cetak kartu bukti pendaftaran di menu Pendaftaran.</p>
                <a href="{{ route('mahasiswa.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Lihat Pendaftaran Saya</a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
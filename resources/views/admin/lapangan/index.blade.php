@extends('layouts.app')

@section('title', 'Kelola Lapangan')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">🏟️ Daftar Lapangan</h2>
        <p class="text-gray-500 text-sm mt-1">Kelola semua data lapangan futsal</p>
    </div>
    <a href="{{ route('admin.lapangan.create') }}" 
       class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-5 py-2.5 rounded-xl transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span class="font-medium">Tambah Lapangan</span>
    </a>
</div>

@if($lapangans->isEmpty())
    <div class="bg-white rounded-2xl shadow-xl p-16 text-center border-2 border-dashed border-gray-300">
        <div class="text-7xl mb-6">🏟️</div>
        <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum Ada Lapangan</h3>
        <p class="text-gray-500 mb-6">Mulai dengan menambahkan lapangan futsal pertama Anda</p>
        <a href="{{ route('admin.lapangan.create') }}" 
           class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl transition">
            + Tambah Lapangan Sekarang
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($lapangans as $lapangan)
        <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-2">
            <!-- Foto dengan overlay -->
            <div class="h-52 bg-gradient-to-br from-blue-50 to-indigo-50 relative overflow-hidden">
                @if($lapangan->foto_lapangan)
                    <img src="{{ asset('storage/' . $lapangan->foto_lapangan) }}" 
                         alt="{{ $lapangan->nama_lapangan }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <div class="text-center">
                            <span class="text-6xl block mb-2">🏟️</span>
                            <span class="text-sm font-medium">Belum ada foto</span>
                        </div>
                    </div>
                @endif
                <!-- Badge status -->
                <div class="absolute top-3 right-3 bg-green-500 text-white text-xs px-3 py-1 rounded-full shadow-lg">
                    Tersedia
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-5">
                <h3 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors duration-300">
                    {{ $lapangan->nama_lapangan }}
                </h3>
                
                <div class="mt-3 space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600 font-medium">Harga Normal</span>
                        <span class="text-gray-900 font-bold">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm bg-orange-50 p-2 rounded-lg">
                        <span class="text-orange-700 font-medium">⚡ Weekend</span>
                        <span class="text-orange-700 font-bold">+50%</span>
                    </div>
                    <div class="flex items-center justify-between text-sm bg-green-50 p-2 rounded-lg">
                        <span class="text-green-700 font-medium">🎯 Diskon</span>
                        <span class="text-green-700 font-bold">10% (≥3 jam)</span>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.lapangan.edit', $lapangan->id) }}" 
                       class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-center px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 shadow-md hover:shadow-lg">
                        ✏️ Edit
                    </a>
                    <form action="{{ route('admin.lapangan.destroy', $lapangan->id) }}" method="POST" 
                          onsubmit="return confirm('Yakin ingin menghapus lapangan {{ $lapangan->nama_lapangan }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
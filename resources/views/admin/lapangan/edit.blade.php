@extends('layouts.app')

@section('title', 'Edit Lapangan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">✏️ Edit Lapangan</h2>
        <a href="{{ route('admin.lapangan.index') }}" class="text-gray-600 hover:text-gray-800">
            ← Kembali
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- Preview Foto -->
        @if($lapangan->foto_lapangan)
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Saat Ini</label>
                <img src="{{ asset('storage/' . $lapangan->foto_lapangan) }}" 
                     alt="{{ $lapangan->nama_lapangan }}" 
                     class="w-32 h-32 object-cover rounded-lg border">
            </div>
        @endif

        <form action="{{ route('admin.lapangan.update', $lapangan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label for="nama_lapangan" class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Lapangan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_lapangan" id="nama_lapangan" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nama_lapangan') border-red-500 @enderror" 
                       value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" 
                       placeholder="Contoh: Lapangan A" required>
                @error('nama_lapangan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="harga_per_jam" class="block text-sm font-medium text-gray-700 mb-1">
                    Harga per Jam (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="harga_per_jam" id="harga_per_jam" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('harga_per_jam') border-red-500 @enderror" 
                       value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" 
                       placeholder="Contoh: 100000" min="0" step="1000" required>
                @error('harga_per_jam')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="foto_lapangan" class="block text-sm font-medium text-gray-700 mb-1">
                    Ganti Foto Lapangan
                </label>
                <input type="file" name="foto_lapangan" id="foto_lapangan" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('foto_lapangan') border-red-500 @enderror" 
                       accept="image/*">
                @error('foto_lapangan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-sm text-gray-500 mt-1">* Kosongkan jika tidak ingin mengganti foto</p>
            </div>

            <div class="flex gap-3 pt-4 border-t">
                <button type="submit" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition">
                    💾 Update Lapangan
                </button>
                <a href="{{ route('admin.lapangan.index') }}" 
                   class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 font-medium py-2 px-4 rounded-lg transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
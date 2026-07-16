@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<!-- Header dengan greeting -->
<div class="mb-8">
    <div class="flex items-center gap-4 mb-2">
        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-2xl font-bold shadow-lg">
            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard Admin</h2>
            <p class="text-gray-500 text-sm flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span>
                Selamat datang kembali, <span class="font-semibold text-gray-700">{{ Auth::user()->name }}</span>!
            </p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Card 1: Kelola Lapangan -->
    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-2 border border-gray-100">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                    🏟️
                </div>
                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Admin</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">Kelola Lapangan</h3>
            <p class="text-gray-500 text-sm mb-5 leading-relaxed">Tambah, edit, atau hapus data lapangan futsal</p>
            <a href="{{ route('admin.lapangan.index') }}" 
               class="inline-flex items-center justify-between w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-300 shadow-md hover:shadow-lg group-hover:shadow-blue-200">
                <span>Kelola Lapangan</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Card 2: Verifikasi -->
    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-2 border border-gray-100">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                    ✅
                </div>
                <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Verifikasi</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors">Verifikasi Reservasi</h3>
            <p class="text-gray-500 text-sm mb-5 leading-relaxed">Verifikasi bukti transfer reservasi pelanggan</p>
            <a href="{{ route('admin.verifikasi') }}" 
               class="inline-flex items-center justify-between w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-300 shadow-md hover:shadow-lg group-hover:shadow-green-200">
                <span>Verifikasi</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Card 3: Semua Reservasi -->
    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-2 border border-gray-100">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                    📋
                </div>
                <span class="bg-purple-100 text-purple-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Monitoring</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors">Semua Reservasi</h3>
            <p class="text-gray-500 text-sm mb-5 leading-relaxed">Lihat dan update status reservasi semua pelanggan</p>
            <a href="{{ route('admin.reservasi.index') }}" 
               class="inline-flex items-center justify-between w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-300 shadow-md hover:shadow-lg group-hover:shadow-purple-200">
                <span>Lihat Reservasi</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Card 4: Cetak Laporan -->
    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-2 border border-gray-100">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                    📄
                </div>
                <span class="bg-red-100 text-red-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">PDF</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-red-600 transition-colors">Cetak Laporan</h3>
            <p class="text-gray-500 text-sm mb-5 leading-relaxed">Cetak laporan reservasi dalam format PDF</p>
            <a href="{{ route('admin.pdf.laporan') }}" 
               target="_blank"
               class="inline-flex items-center justify-between w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-300 shadow-md hover:shadow-lg group-hover:shadow-red-200">
                <span>Cetak Laporan</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</div>

<!-- Statistik tambahan (opsional) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 border border-blue-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-600 text-sm font-semibold">Total Lapangan</p>
                <p class="text-3xl font-extrabold text-blue-700">{{ \App\Models\Lapangan::count() }}</p>
            </div>
            <div class="text-4xl">🏟️</div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 border border-green-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-600 text-sm font-semibold">Total Reservasi</p>
                <p class="text-3xl font-extrabold text-green-700">{{ \App\Models\Reservasi::count() }}</p>
            </div>
            <div class="text-4xl">📋</div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-6 border border-yellow-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-600 text-sm font-semibold">Menunggu Verifikasi</p>
                <p class="text-3xl font-extrabold text-yellow-700">{{ \App\Models\Reservasi::where('status', 'Menunggu Konfirmasi')->count() }}</p>
            </div>
            <div class="text-4xl">⏳</div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6 border border-purple-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-600 text-sm font-semibold">Reservasi Selesai</p>
                <p class="text-3xl font-extrabold text-purple-700">{{ \App\Models\Reservasi::where('status', 'Selesai')->count() }}</p>
            </div>
            <div class="text-4xl">✅</div>
        </div>
    </div>
</div>
@endsection
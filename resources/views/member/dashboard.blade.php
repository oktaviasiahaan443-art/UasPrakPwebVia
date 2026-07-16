@extends('layouts.app')

@section('title', 'Dashboard Member')

@section('content')
<!-- Header dengan greeting -->
<div class="mb-8">
    <div class="flex items-center gap-4 mb-2">
        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-emerald-500/30">
            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard Member</h2>
            <p class="text-gray-500 text-sm flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                Selamat datang kembali, <span class="font-semibold text-gray-700">{{ Auth::user()->name }}</span>!
            </p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Card 1: Buat Reservasi -->
    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-2 border border-gray-100 relative">
        <!-- Background decoration -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/5 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-blue-500/5 rounded-full -ml-12 -mb-12"></div>
        
        <div class="p-6 relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                    📝
                </div>
                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 inline-block"></span>
                    Member
                </span>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">Buat Reservasi</h3>
            <p class="text-gray-500 text-sm mb-5 leading-relaxed">Reservasi lapangan futsal sekarang juga</p>
            <a href="{{ route('member.reservasi.create') }}" 
               class="inline-flex items-center justify-between w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-5 py-3 rounded-xl text-sm font-medium transition-all duration-300 shadow-md hover:shadow-lg group-hover:shadow-blue-200">
                <span>Buat Reservasi</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Card 2: History Reservasi -->
    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-2 border border-gray-100 relative">
        <!-- Background decoration -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/5 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-emerald-500/5 rounded-full -ml-12 -mb-12"></div>
        
        <div class="p-6 relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                    📊
                </div>
                <span class="bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                    History
                </span>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-emerald-600 transition-colors">History Reservasi</h3>
            <p class="text-gray-500 text-sm mb-5 leading-relaxed">Lihat riwayat reservasi Anda</p>
            <a href="{{ route('member.reservasi.history') }}" 
               class="inline-flex items-center justify-between w-full bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white px-5 py-3 rounded-xl text-sm font-medium transition-all duration-300 shadow-md hover:shadow-lg group-hover:shadow-emerald-200">
                <span>Lihat History</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</div>

<!-- Statistik Ringkas -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-5 border border-blue-200 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-600 text-xs font-semibold uppercase tracking-wider">Total Reservasi</p>
                <p class="text-2xl font-extrabold text-blue-700 mt-1">{{ \App\Models\Reservasi::where('user_id', Auth::id())->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center text-2xl">
                📋
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-5 border border-yellow-200 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-600 text-xs font-semibold uppercase tracking-wider">Menunggu</p>
                <p class="text-2xl font-extrabold text-yellow-700 mt-1">{{ \App\Models\Reservasi::where('user_id', Auth::id())->where('status', 'Menunggu Konfirmasi')->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-yellow-500/20 flex items-center justify-center text-2xl">
                ⏳
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-5 border border-green-200 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-600 text-xs font-semibold uppercase tracking-wider">Selesai</p>
                <p class="text-2xl font-extrabold text-green-700 mt-1">{{ \App\Models\Reservasi::where('user_id', Auth::id())->where('status', 'Selesai')->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-500/20 flex items-center justify-center text-2xl">
                ✅
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-5 border border-purple-200 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-600 text-xs font-semibold uppercase tracking-wider">Dibatalkan</p>
                <p class="text-2xl font-extrabold text-purple-700 mt-1">{{ \App\Models\Reservasi::where('user_id', Auth::id())->where('status', 'Dibatalkan')->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center text-2xl">
                ❌
            </div>
        </div>
    </div>
</div>

<!-- Tips & Informasi -->
<div class="mt-8 bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50 rounded-2xl p-6 border border-indigo-100 shadow-sm">
    <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-2xl shadow-lg shadow-indigo-500/30 flex-shrink-0">
            💡
        </div>
        <div>
            <h4 class="text-lg font-bold text-gray-800 mb-1">Tips Reservasi</h4>
            <p class="text-gray-600 text-sm leading-relaxed">
                • Lakukan reservasi minimal 1 hari sebelum jadwal bermain untuk memastikan ketersediaan lapangan.<br>
                • Pembayaran harus dilakukan maksimal 2 jam setelah reservasi dibuat.<br>
                • Batalkan reservasi minimal 2 jam sebelum jadwal untuk menghindari denda.
            </p>
        </div>
    </div>
</div>
@endsection
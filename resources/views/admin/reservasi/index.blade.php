@extends('layouts.app')

@section('title', 'Semua Reservasi')

@section('content')
<!-- Header dengan tombol cetak -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">📋 Semua Reservasi</h2>
        <p class="text-gray-500 text-sm mt-1">Kelola semua reservasi yang ada</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.pdf.laporan') }}" 
           target="_blank"
           class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-5 py-2.5 rounded-xl transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span class="font-medium">Cetak Laporan</span>
        </a>
    </div>
</div>

@if($reservasis->isEmpty())
    <div class="bg-white rounded-2xl shadow-xl p-16 text-center border-2 border-dashed border-gray-300">
        <div class="text-7xl mb-6">📋</div>
        <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum Ada Reservasi</h3>
        <p class="text-gray-500">Belum ada reservasi yang dibuat</p>
    </div>
@else
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Member</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Lapangan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal & Jam</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Durasi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($reservasis as $reservasi)
                    <tr class="hover:bg-blue-50 transition-colors duration-200 group">
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-gray-900 bg-gray-100 px-3 py-1 rounded-full">#{{ $reservasi->id }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($reservasi->user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $reservasi->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $reservasi->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-lg">🏟️</span>
                                <span class="text-sm font-medium text-gray-900">{{ $reservasi->lapangan->nama_lapangan }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900">{{ $reservasi->tanggal_reservasi->format('d/m/Y') }}</div>
                            <div class="text-xs text-blue-600 font-medium bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-1">
                                🕐 {{ $reservasi->jam_mulai }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-gray-900 bg-purple-50 px-3 py-1 rounded-full">
                                {{ $reservasi->durasi }} jam
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full">
                                Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1.5 text-xs font-bold rounded-full shadow-sm inline-flex items-center gap-1
                                @if($reservasi->status == 'Menunggu Konfirmasi') bg-yellow-100 text-yellow-800 border border-yellow-300
                                @elseif($reservasi->status == 'Dikonfirmasi') bg-blue-100 text-blue-800 border border-blue-300
                                @elseif($reservasi->status == 'Selesai') bg-green-100 text-green-800 border border-green-300
                                @elseif($reservasi->status == 'Dibatalkan') bg-red-100 text-red-800 border border-red-300
                                @endif">
                                <span class="w-1.5 h-1.5 rounded-full inline-block
                                    @if($reservasi->status == 'Menunggu Konfirmasi') bg-yellow-500
                                    @elseif($reservasi->status == 'Dikonfirmasi') bg-blue-500
                                    @elseif($reservasi->status == 'Selesai') bg-green-500
                                    @elseif($reservasi->status == 'Dibatalkan') bg-red-500
                                    @endif">
                                </span>
                                {{ $reservasi->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <!-- Tombol PDF -->
                                <a href="{{ route('admin.pdf.kwitansi', $reservasi) }}" 
                                   target="_blank"
                                   class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition-all duration-300 shadow-md hover:shadow-lg flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    PDF
                                </a>
                                
                                <!-- Form Update Status -->
                                @can('ubah-status-reservasi', $reservasi)
                                    <form action="{{ route('admin.reservasi.update-status', $reservasi) }}" method="POST" class="flex items-center gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="text-xs border-2 border-gray-200 rounded-lg px-2 py-1.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                            <option value="Dikonfirmasi" {{ $reservasi->status == 'Dikonfirmasi' ? 'selected' : '' }}>✅ Konfirmasi</option>
                                            <option value="Selesai" {{ $reservasi->status == 'Selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                            <option value="Dibatalkan" {{ $reservasi->status == 'Dibatalkan' ? 'selected' : '' }}>❌ Batalkan</option>
                                        </select>
                                        <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-xs px-3 py-1.5 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg font-medium">
                                            Update
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400 italic">Tidak ada aksi</span>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
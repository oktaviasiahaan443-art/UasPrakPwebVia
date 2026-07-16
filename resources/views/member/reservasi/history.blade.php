@extends('layouts.app')

@section('title', 'History Reservasi')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">📊 History Reservasi</h2>
        <p class="text-gray-600 text-sm">Riwayat semua reservasi Anda</p>
    </div>
    <a href="{{ route('member.reservasi.create') }}" 
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
        + Buat Reservasi
    </a>
</div>

@if($reservasis->isEmpty())
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <div class="text-6xl mb-4">📊</div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Reservasi</h3>
        <p class="text-gray-500">Mulai reservasi lapangan futsal sekarang!</p>
        <a href="{{ route('member.reservasi.create') }}" 
           class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
            Buat Reservasi
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($reservasis as $reservasi)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="flex flex-col md:flex-row">
                <!-- Status Badge -->
                <div class="md:w-32 flex items-center justify-center p-4 bg-gray-50 border-b md:border-b-0 md:border-r">
                    <span class="px-3 py-2 text-sm rounded-full text-center
                        @if($reservasi->status == 'Menunggu Konfirmasi') bg-yellow-100 text-yellow-800
                        @elseif($reservasi->status == 'Dikonfirmasi') bg-blue-100 text-blue-800
                        @elseif($reservasi->status == 'Selesai') bg-green-100 text-green-800
                        @elseif($reservasi->status == 'Dibatalkan') bg-red-100 text-red-800
                        @endif">
                        {{ $reservasi->status }}
                    </span>
                </div>
                
                <!-- Content -->
                <div class="flex-1 p-4">
                    <div class="flex flex-wrap items-start justify-between">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">{{ $reservasi->lapangan->nama_lapangan }}</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-2 text-sm">
                                <div>
                                    <p class="text-gray-500">Tanggal</p>
                                    <p class="font-medium">{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Jam Mulai</p>
                                    <p class="font-medium">{{ $reservasi->jam_mulai }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Durasi</p>
                                    <p class="font-medium">{{ $reservasi->durasi }} jam</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Total Bayar</p>
                                    <p class="font-bold text-blue-600">Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bukti Transfer -->
                        @if($reservasi->bukti_transfer)
                            <div class="mt-3 md:mt-0">
                                <button onclick="toggleBukti('{{ $reservasi->id }}')" 
                                        class="text-blue-600 hover:text-blue-800 text-sm flex items-center">
                                    📷 Lihat Bukti Transfer
                                </button>
                                <div id="preview_{{ $reservasi->id }}" class="mt-2 hidden">
                                    <img src="{{ asset('storage/' . $reservasi->bukti_transfer) }}" 
                                         alt="Bukti Transfer" 
                                         class="w-32 h-32 object-cover rounded-lg border">
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Info Tambahan -->
                    <div class="mt-3 pt-3 border-t flex flex-wrap gap-4 text-xs text-gray-500">
                        <span>🆔 #{{ $reservasi->id }}</span>
                        <span>📅 {{ \Carbon\Carbon::parse($reservasi->created_at)->format('d/m/Y H:i') }}</span>
                        @if($reservasi->status == 'Menunggu Konfirmasi')
                            <span class="text-yellow-600">⏳ Menunggu verifikasi admin</span>
                        @elseif($reservasi->status == 'Dikonfirmasi')
                            <span class="text-blue-600">✅ Reservasi telah dikonfirmasi</span>
                        @elseif($reservasi->status == 'Selesai')
                            <span class="text-green-600">🎉 Reservasi selesai</span>
                        @elseif($reservasi->status == 'Dibatalkan')
                            <span class="text-red-600">❌ Reservasi dibatalkan</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination jika diperlukan -->
    @if(method_exists($reservasis, 'links'))
        <div class="mt-6">
            {{ $reservasis->links() }}
        </div>
    @endif
@endif

<script>
function toggleBukti(id) {
    const preview = document.getElementById('preview_' + id);
    if (preview) {
        preview.classList.toggle('hidden');
    }
}
</script>
@endsection
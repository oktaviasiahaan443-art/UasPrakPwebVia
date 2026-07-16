@extends('layouts.app')

@section('title', 'Verifikasi Reservasi')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">✅ Verifikasi Bukti Transfer</h2>
        <p class="text-gray-600 text-sm">Verifikasi bukti transfer dari member</p>
    </div>
</div>

@if($reservasis->isEmpty())
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <div class="text-6xl mb-4">✅</div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak Ada Verifikasi</h3>
        <p class="text-gray-500">Semua reservasi sudah terverifikasi</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($reservasis as $reservasi)
        <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
            <!-- Bukti Transfer -->
            <div class="h-48 bg-gray-100 relative">
                @if($reservasi->bukti_transfer)
                    <img src="{{ asset('storage/' . $reservasi->bukti_transfer) }}" 
                         alt="Bukti Transfer" 
                         class="w-full h-full object-contain">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        <span class="text-4xl">📷</span>
                    </div>
                @endif
                <span class="absolute top-2 right-2 bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">
                    Menunggu Verifikasi
                </span>
            </div>

            <!-- Content -->
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-gray-800">{{ $reservasi->lapangan->nama_lapangan }}</h3>
                    <span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded">
                        #{{ $reservasi->id }}
                    </span>
                </div>
                
                <div class="space-y-1 text-sm">
                    <p><span class="text-gray-500">Member:</span> {{ $reservasi->user->name }}</p>
                    <p><span class="text-gray-500">Tanggal:</span> {{ $reservasi->tanggal_reservasi->format('d/m/Y') }}</p>
                    <p><span class="text-gray-500">Jam:</span> {{ $reservasi->jam_mulai }}</p>
                    <p><span class="text-gray-500">Durasi:</span> {{ $reservasi->durasi }} jam</p>
                    <p class="font-semibold text-blue-600">
                        <span class="text-gray-500">Total:</span> Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                    </p>
                </div>

                <!-- Action -->
                <form action="{{ route('admin.reservasi.update-status', $reservasi) }}" method="POST" class="mt-4 flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="flex-1 border rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="Dikonfirmasi">✅ Konfirmasi</option>
                        <option value="Dibatalkan">❌ Batalkan</option>
                    </select>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg text-sm transition">
                        Proses
                    </button>
                </form>
            </div>
                            </form>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
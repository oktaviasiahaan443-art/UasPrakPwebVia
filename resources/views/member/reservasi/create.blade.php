@extends('layouts.app')

@section('title', 'Buat Reservasi')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">📝 Buat Reservasi</h2>
            <p class="text-gray-600 text-sm">Isi form di bawah untuk melakukan reservasi</p>
        </div>
        <a href="{{ route('member.dashboard') }}" class="text-gray-600 hover:text-gray-800">
            ← Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Reservasi -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <form action="{{ route('member.reservasi.store') }}" method="POST" enctype="multipart/form-data" id="reservasiForm">
                    @csrf
                    
                    <div class="space-y-4">
                        <!-- Pilih Lapangan -->
                        <div>
                            <label for="lapangan_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Pilih Lapangan <span class="text-red-500">*</span>
                            </label>
                            <select name="lapangan_id" id="lapangan_id" 
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('lapangan_id') border-red-500 @enderror" 
                                    required>
                                <option value="">-- Pilih Lapangan --</option>
                                @foreach($lapangans as $lapangan)
                                    <option value="{{ $lapangan->id }}" 
                                            data-harga="{{ $lapangan->harga_per_jam }}"
                                            data-nama="{{ $lapangan->nama_lapangan }}">
                                        {{ $lapangan->nama_lapangan }} - Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam
                                    </option>
                                @endforeach
                            </select>
                            @error('lapangan_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal Reservasi -->
                        <div>
                            <label for="tanggal_reservasi" class="block text-sm font-medium text-gray-700 mb-1">
                                Tanggal Reservasi <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tanggal_reservasi" id="tanggal_reservasi" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('tanggal_reservasi') border-red-500 @enderror" 
                                   min="{{ date('Y-m-d') }}" 
                                   value="{{ old('tanggal_reservasi') }}" required>
                            @error('tanggal_reservasi')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jam Mulai -->
                        <div>
                            <label for="jam_mulai" class="block text-sm font-medium text-gray-700 mb-1">
                                Jam Mulai <span class="text-red-500">*</span>
                            </label>
                            <input type="time" name="jam_mulai" id="jam_mulai" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jam_mulai') border-red-500 @enderror" 
                                   value="{{ old('jam_mulai', '09:00') }}" required>
                            @error('jam_mulai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Durasi -->
                        <div>
                            <label for="durasi" class="block text-sm font-medium text-gray-700 mb-1">
                                Durasi (Jam) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="durasi" id="durasi" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('durasi') border-red-500 @enderror" 
                                   value="{{ old('durasi', 1) }}" 
                                   min="1" max="24" required>
                            @error('durasi')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-sm text-green-600 mt-1">🎯 Diskon 10% untuk durasi 3 jam atau lebih</p>
                        </div>

                        <!-- Bukti Transfer -->
                        <div>
                            <label for="bukti_transfer" class="block text-sm font-medium text-gray-700 mb-1">
                                Bukti Transfer
                            </label>
                            <input type="file" name="bukti_transfer" id="bukti_transfer" 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('bukti_transfer') border-red-500 @enderror" 
                                   accept="image/*">
                            @error('bukti_transfer')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-sm text-gray-500 mt-1">* Maksimal 2MB (JPG, PNG, JPEG)</p>
                            <p class="text-sm text-blue-600 mt-1">💡 Upload bukti transfer untuk mempercepat verifikasi</p>
                        </div>

                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-lg transition">
                            📅 Buat Reservasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar - Perhitungan Biaya -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">💰 Perhitungan Biaya</h3>
                <div id="perhitungan" class="space-y-3 text-sm">
                    <div class="pb-3 border-b">
                        <p class="text-gray-500">Lapangan</p>
                        <p class="font-medium" id="nama_lapangan_display">-</p>
                    </div>
                    <div class="pb-3 border-b">
                        <p class="text-gray-500">Harga Normal</p>
                        <p class="font-medium" id="harga_normal">Rp 0</p>
                    </div>
                    <div class="pb-3 border-b">
                        <p class="text-gray-500">Harga Akhir Pekan (+50%)</p>
                        <p class="font-medium text-orange-600" id="harga_weekend">Rp 0</p>
                    </div>
                    <div class="pb-3 border-b">
                        <p class="text-gray-500">Durasi</p>
                        <p class="font-medium" id="durasi_display">0 jam</p>
                    </div>
                    <div class="pb-3 border-b">
                        <p class="text-gray-500">Subtotal</p>
                        <p class="font-medium" id="subtotal">Rp 0</p>
                    </div>
                    <div class="pb-3 border-b">
                        <p class="text-gray-500">Diskon 10%</p>
                        <p class="font-medium text-green-600" id="diskon">Rp 0</p>
                    </div>
                    <div class="pt-2">
                        <p class="text-gray-600 text-xs">Total Bayar</p>
                        <p class="text-2xl font-bold text-blue-600" id="total">Rp 0</p>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-blue-50 rounded-lg text-xs text-blue-700">
                    💡 Weekend (Sabtu/Minggu) harga +50%
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lapanganSelect = document.getElementById('lapangan_id');
    const tanggalInput = document.getElementById('tanggal_reservasi');
    const durasiInput = document.getElementById('durasi');
    
    const namaDisplay = document.getElementById('nama_lapangan_display');
    const hargaNormalDisplay = document.getElementById('harga_normal');
    const hargaWeekendDisplay = document.getElementById('harga_weekend');
    const durasiDisplay = document.getElementById('durasi_display');
    const subtotalDisplay = document.getElementById('subtotal');
    const diskonDisplay = document.getElementById('diskon');
    const totalDisplay = document.getElementById('total');
    
    function hitungBiaya() {
        const selectedOption = lapanganSelect.options[lapanganSelect.selectedIndex];
        const harga = parseFloat(selectedOption?.dataset?.harga) || 0;
        const nama = selectedOption?.dataset?.nama || '-';
        const tanggal = tanggalInput.value;
        const durasi = parseInt(durasiInput.value) || 0;
        
        // Cek apakah weekend
        let isWeekend = false;
        if (tanggal) {
            const date = new Date(tanggal);
            const day = date.getDay();
            isWeekend = (day === 0 || day === 6); // 0 = Minggu, 6 = Sabtu
        }
        
        // Hitung harga
        let hargaAkhir = harga;
        if (isWeekend) {
            hargaAkhir = harga * 1.5;
        }
        
        let subtotal = hargaAkhir * durasi;
        let diskon = 0;
        
        // Diskon 10% jika durasi >= 3
        if (durasi >= 3) {
            diskon = subtotal * 0.1;
        }
        
        let total = subtotal - diskon;
        
        // Update display
        namaDisplay.textContent = nama;
        hargaNormalDisplay.textContent = 'Rp ' + formatRupiah(harga);
        hargaWeekendDisplay.textContent = 'Rp ' + formatRupiah(hargaAkhir);
        durasiDisplay.textContent = durasi + ' jam';
        subtotalDisplay.textContent = 'Rp ' + formatRupiah(subtotal);
        diskonDisplay.textContent = diskon > 0 ? '- Rp ' + formatRupiah(diskon) : 'Rp 0';
        totalDisplay.textContent = 'Rp ' + formatRupiah(total);
        
        // Highlight weekend
        if (isWeekend) {
            hargaWeekendDisplay.style.color = '#dc2626';
            hargaWeekendDisplay.style.fontWeight = 'bold';
        } else {
            hargaWeekendDisplay.style.color = '#ea580c';
            hargaWeekendDisplay.style.fontWeight = 'normal';
        }
    }
    
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(Math.round(angka));
    }
    
    // Event listeners
    lapanganSelect.addEventListener('change', hitungBiaya);
    tanggalInput.addEventListener('change', hitungBiaya);
    durasiInput.addEventListener('input', hitungBiaya);
    
    // Initial calculation
    hitungBiaya();
});
</script>
@endsection
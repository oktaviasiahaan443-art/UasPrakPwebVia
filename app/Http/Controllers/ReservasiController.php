<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ReservasiController extends Controller
{
    public function create()
    {
        $lapangans = Lapangan::all();
        return view('member.reservasi.create', compact('lapangans'));
    }

    public function store(Request $request)
    {
        try {
            // Validasi manual
            $validated = $request->validate([
                'lapangan_id' => 'required|exists:lapangans,id',
                'tanggal_reservasi' => 'required|date|after_or_equal:today',
                'jam_mulai' => 'required|date_format:H:i',
                'durasi' => 'required|integer|min:1|max:24',
                'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], [
                'lapangan_id.required' => 'Silakan pilih lapangan',
                'lapangan_id.exists' => 'Lapangan yang dipilih tidak valid',
                'tanggal_reservasi.required' => 'Tanggal reservasi wajib diisi',
                'tanggal_reservasi.date' => 'Format tanggal tidak valid',
                'tanggal_reservasi.after_or_equal' => 'Tanggal reservasi tidak boleh sebelum hari ini',
                'jam_mulai.required' => 'Jam mulai wajib diisi',
                'jam_mulai.date_format' => 'Format jam tidak valid (HH:MM)',
                'durasi.required' => 'Durasi wajib diisi',
                'durasi.integer' => 'Durasi harus berupa angka',
                'durasi.min' => 'Durasi minimal 1 jam',
                'durasi.max' => 'Durasi maksimal 24 jam',
                'bukti_transfer.image' => 'File harus berupa gambar',
                'bukti_transfer.mimes' => 'Format gambar harus JPG, PNG, atau JPEG',
                'bukti_transfer.max' => 'Ukuran gambar maksimal 2MB',
            ]);

            $lapangan = Lapangan::find($validated['lapangan_id']);
            
            // Hitung total bayar
            $tanggal = Carbon::parse($validated['tanggal_reservasi']);
            $harga = $lapangan->harga_per_jam;
            
            // Tambahan 50% untuk akhir pekan
            if ($tanggal->isSaturday() || $tanggal->isSunday()) {
                $harga = $harga * 1.5;
            }
            
            $total = $harga * $validated['durasi'];
            
            // Diskon 10% jika durasi >= 3 jam
            if ($validated['durasi'] >= 3) {
                $total = $total * 0.9;
            }
            
            $validated['user_id'] = Auth::id();
            $validated['total_bayar'] = $total;
            $validated['status'] = 'Menunggu Konfirmasi';
            
            // Upload bukti transfer
            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('bukti_transfer', $filename, 'public');
                $validated['bukti_transfer'] = $path;
            }
            
            $reservasi = Reservasi::create($validated);
            
            return redirect()->route('member.reservasi.history')
                ->with('success', 'Reservasi berhasil dibuat! Menunggu konfirmasi admin.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Error membuat reservasi: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat reservasi: ' . $e->getMessage());
        }
    }

    public function history()
    {
        $reservasis = Reservasi::where('user_id', Auth::id())
            ->with('lapangan')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('member.reservasi.history', compact('reservasis'));
    }

    public function adminIndex()
    {
        $reservasis = Reservasi::with(['user', 'lapangan'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.reservasi.index', compact('reservasis'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        try {
            $request->validate([
                'status' => 'required|in:Dikonfirmasi,Selesai,Dibatalkan'
            ]);
            
            $reservasi->update(['status' => $request->status]);
            
            return redirect()->back()
                ->with('success', 'Status reservasi berhasil diupdate!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal update status: ' . $e->getMessage());
        }
    }

    public function verifikasi()
    {
        $reservasis = Reservasi::whereNotNull('bukti_transfer')
            ->with(['user', 'lapangan'])
            ->where('status', 'Menunggu Konfirmasi')
            ->orderBy('created_at', 'asc')
            ->get();
        return view('admin.reservasi.verifikasi', compact('reservasis'));
    }
}
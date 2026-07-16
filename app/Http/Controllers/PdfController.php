<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function cetakKwitansi(Reservasi $reservasi)
    {
        $data = [
            'reservasi' => $reservasi,
            'user' => $reservasi->user,
            'lapangan' => $reservasi->lapangan,
            'tanggal_cetak' => now()->format('d/m/Y H:i:s'),
        ];
        
        $pdf = Pdf::loadView('admin.pdf.kwitansi', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('kwitansi-reservasi-' . $reservasi->id . '.pdf');
    }

    public function laporanSemua()
    {
        $reservasis = Reservasi::with(['user', 'lapangan'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $data = [
            'reservasis' => $reservasis,
            'total_reservasi' => $reservasis->count(),
            'total_pendapatan' => $reservasis->sum('total_bayar'),
            'tanggal_cetak' => now()->format('d/m/Y H:i:s'),
        ];
        
        $pdf = Pdf::loadView('admin.pdf.laporan', $data);
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('laporan-reservasi.pdf');
    }
}
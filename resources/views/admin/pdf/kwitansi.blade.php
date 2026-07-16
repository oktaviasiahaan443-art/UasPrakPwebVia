<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Reservasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #2563eb;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info {
            margin-bottom: 30px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 5px 0;
        }
        .info .label {
            font-weight: bold;
            width: 150px;
        }
        .detail {
            margin: 30px 0;
        }
        .detail table {
            width: 100%;
            border-collapse: collapse;
        }
        .detail th {
            background: #f3f4f6;
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        .detail td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        .total {
            margin-top: 30px;
            text-align: right;
            border-top: 2px solid #333;
            padding-top: 20px;
        }
        .total .amount {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            color: #666;
            font-size: 12px;
        }
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
        .status-menunggu { background: #fef3c7; color: #92400e; }
        .status-dikonfirmasi { background: #dbeafe; color: #1e40af; }
        .status-selesai { background: #d1fae5; color: #065f46; }
        .status-dibatalkan { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚽ SIREGA</h1>
        <p>Sistem Reservasi Lapangan Futsal</p>
        <p style="font-size: 14px; color: #999;">Kwitansi Reservasi</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td class="label">No. Reservasi</td>
                <td>: #{{ $reservasi->id }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Cetak</td>
                <td>: {{ $tanggal_cetak }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>: 
                    <span class="status status-{{ strtolower(str_replace(' ', '-', $reservasi->status)) }}">
                        {{ $reservasi->status }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div class="detail">
        <h3>Detail Reservasi</h3>
        <table>
            <tr>
                <th>Member</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Durasi</th>
                <th>Total</th>
            </tr>
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $lapangan->nama_lapangan }}</td>
                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d/m/Y') }}</td>
                <td>{{ $reservasi->jam_mulai }}</td>
                <td>{{ $reservasi->durasi }} jam</td>
                <td><strong>Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="total">
        <p>Total Bayar</p>
        <p class="amount">Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</p>
        <p style="font-size: 12px; color: #666; margin-top: 5px;">
            @if(\Carbon\Carbon::parse($reservasi->tanggal_reservasi)->isSaturday() || \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->isSunday())
                * Termasuk biaya akhir pekan (+50%)
            @endif
            @if($reservasi->durasi >= 3)
                * Diskon 10% untuk durasi 3 jam atau lebih
            @endif
        </p>
    </div>

    <div class="footer">
        <p>Terima kasih telah menggunakan layanan kami</p>
        <p>© {{ date('Y') }} SIREGA - Sistem Reservasi Lapangan Futsal</p>
    </div>
</body>
</html>
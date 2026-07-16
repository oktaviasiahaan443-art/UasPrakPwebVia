<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Reservasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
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
        .summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 20px;
            background: #f3f4f6;
            border-radius: 8px;
        }
        .summary-item {
            text-align: center;
        }
        .summary-item .number {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
        }
        .summary-item .label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #1e293b;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f8fafc;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }
        .status-menunggu { background: #fef3c7; color: #92400e; }
        .status-dikonfirmasi { background: #dbeafe; color: #1e40af; }
        .status-selesai { background: #d1fae5; color: #065f46; }
        .status-dibatalkan { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 30px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚽ SIREGA</h1>
        <p>Sistem Reservasi Lapangan Futsal</p>
        <p style="font-size: 14px; color: #999;">Laporan Reservasi</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <div class="number">{{ $total_reservasi }}</div>
            <div class="label">Total Reservasi</div>
        </div>
        <div class="summary-item">
            <div class="number">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</div>
            <div class="label">Total Pendapatan</div>
        </div>
        <div class="summary-item">
            <div class="number">{{ $reservasis->where('status', 'Selesai')->count() }}</div>
            <div class="label">Selesai</div>
        </div>
        <div class="summary-item">
            <div class="number">{{ $reservasis->where('status', 'Menunggu Konfirmasi')->count() }}</div>
            <div class="label">Menunggu Konfirmasi</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Member</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Durasi</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservasis as $reservasi)
            <tr>
                <td>{{ $reservasi->id }}</td>
                <td>{{ $reservasi->user->name }}</td>
                <td>{{ $reservasi->lapangan->nama_lapangan }}</td>
                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d/m/Y') }}</td>
                <td>{{ $reservasi->durasi }} jam</td>
                <td>Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</td>
                <td>
                    <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $reservasi->status)) }}">
                        {{ $reservasi->status }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ $tanggal_cetak }}</p>
        <p>© {{ date('Y') }} SIREGA - Sistem Reservasi Lapangan Futsal</p>
    </div>
</body>
</html>
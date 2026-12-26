<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - Kos Aki Maman</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f2447; margin: 24px; font-size: 12px; }
        .header { border-bottom: 3px solid #c9a227; padding-bottom: 12px; margin-bottom: 18px; display: flex; justify-content: space-between; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 16px; }
        .card { border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }
        th { background: #0f2447; color: #fff; }
        .no-print { margin-bottom: 14px; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Save as PDF</button>
    </div>

    <div class="header">
        <div>
            <h2 style="margin:0;">Kos Aki Maman (KAM-web)</h2>
            <div>Laporan Keuangan & Operasional Admin</div>
        </div>
        <div style="text-align:right;">
            <div><strong>Periode:</strong> {{ $periodeLabel }}</div>
            <div><strong>Dicetak:</strong> {{ now()->format('d M Y H:i') }}</div>
        </div>
    </div>

    <div class="grid">
        <div class="card"><strong>Total Pemasukan Valid</strong><br>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        <div class="card"><strong>Penghuni Aktif</strong><br>{{ $penghuniAktif }} orang</div>
        <div class="card"><strong>Kamar</strong><br>Terisi: {{ $statistikKamar['terisi'] }} | Tersedia: {{ $statistikKamar['tersedia'] }} | Perbaikan: {{ $statistikKamar['perbaikan'] }}</div>
    </div>

    <div class="grid" style="grid-template-columns: repeat(5, 1fr);">
        <div class="card">Valid: <strong>{{ $statistikPembayaran['valid'] }}</strong></div>
        <div class="card">Menunggu: <strong>{{ $statistikPembayaran['menunggu_verifikasi'] }}</strong></div>
        <div class="card">Ditolak: <strong>{{ $statistikPembayaran['ditolak'] }}</strong></div>
        <div class="card">Belum Bayar: <strong>{{ $statistikPembayaran['belum_bayar'] }}</strong></div>
        <div class="card">Terlambat: <strong>{{ $statistikPembayaran['terlambat'] }}</strong></div>
    </div>

    <h3>Pembayaran Terbaru</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Penyewa</th>
                <th>Nomor Kamar</th>
                <th>Nominal</th>
                <th>Tanggal Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayaranTerbaru as $row)
                <tr>
                    <td>{{ $row->nama_penyewa ?? '-' }}</td>
                    <td>{{ $row->nomor_kamar ?? '-' }}</td>
                    <td>Rp {{ number_format((int) $row->nominal, 0, ',', '.') }}</td>
                    <td>{{ $row->tanggal_bayar ? \Carbon\Carbon::parse($row->tanggal_bayar)->format('d M Y') : '-' }}</td>
                    <td>{{ str_replace('_', ' ', $row->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">Belum ada data pembayaran pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

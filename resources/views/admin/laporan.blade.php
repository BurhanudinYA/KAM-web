@extends('layouts.admin')

@section('title', 'Laporan Pendapatan - Kos Aki Maman')

@section('content')
@php
    $totalKamar = (int) ($statistikKamar['terisi'] ?? 0)
        + (int) ($statistikKamar['tersedia'] ?? 0)
        + (int) ($statistikKamar['perbaikan'] ?? 0);
    $kamarTerisi = (int) ($statistikKamar['terisi'] ?? 0);
    $rataHunian = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;

    $statValid = (int) ($statistikPembayaran['valid'] ?? 0);
    $statMenunggu = (int) ($statistikPembayaran['menunggu_verifikasi'] ?? 0);
    $statDitolak = (int) ($statistikPembayaran['ditolak'] ?? 0);
    $statBelumBayar = (int) ($statistikPembayaran['belum_bayar'] ?? 0);
    $statTerlambat = (int) ($statistikPembayaran['terlambat'] ?? 0);

    $totalStatus = $statValid + $statMenunggu + $statDitolak + $statBelumBayar + $statTerlambat;
    $pctValid = $totalStatus > 0 ? round(($statValid / $totalStatus) * 100) : 0;
    $pctMenungguBelum = $totalStatus > 0 ? round((($statMenunggu + $statBelumBayar) / $totalStatus) * 100) : 0;
    $pctTerlambatDitolak = $totalStatus > 0 ? round((($statTerlambat + $statDitolak) / $totalStatus) * 100) : 0;

    $totalTertundaDanBelum = $statMenunggu + $statBelumBayar + $statTerlambat;
@endphp

<style>
    .kam-lap { font-family: inherit; color: #0f2447; }
    .kam-lap * { box-sizing: border-box; }

    /* Header */
    .kam-lap-header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
    .kam-lap-title { margin: 0; font-size: 26px; font-weight: 800; color: #0f2447; line-height: 1.2; }
    .kam-lap-sub { margin: 4px 0 0; font-size: 13px; color: #64748b; }
    .kam-lap-actions { display: flex; align-items: center; gap: 10px; position: relative; }
    .kam-lap-select {
        appearance: auto; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px;
        padding: 9px 14px; font-size: 13px; font-weight: 600; color: #0f2447; cursor: pointer;
    }
    .kam-lap-btn-pdf {
        display: inline-flex; align-items: center; gap: 8px; background: #0f2447; color: #fff;
        text-decoration: none; border-radius: 10px; padding: 9px 16px; font-size: 13px; font-weight: 600;
        border: none; cursor: pointer; white-space: nowrap;
    }
    .kam-lap-btn-pdf:hover { background: #183566; }
    .kam-lap-popover {
        position: absolute; right: 0; top: 44px; width: 270px; background: #fff;
        border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px;
        box-shadow: 0 10px 25px rgba(15, 36, 71, 0.12); z-index: 50;
    }
    .kam-lap-popover.is-hidden { display: none; }
    .kam-lap-popover label { display: block; font-size: 11px; color: #64748b; margin-bottom: 4px; }
    .kam-lap-popover input[type="date"] {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px 10px; font-size: 13px; margin-bottom: 10px;
    }

    /* 3 Summary Cards */
    .kam-lap-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin-bottom: 22px; }
    .kam-lap-card {
        background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px;
        box-shadow: 0 2px 8px rgba(15, 36, 71, 0.04); display: flex; flex-direction: column; justify-content: space-between;
    }
    .kam-lap-card--gold { border: 2px solid #e5c158; }
    .kam-lap-card--navy { border-top: 3px solid #0f2447; }
    .kam-lap-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
    .kam-lap-label { margin: 0; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
    .kam-lap-value { margin: 8px 0 0; font-size: 26px; font-weight: 800; color: #0f2447; line-height: 1.1; }
    .kam-lap-icon {
        width: 40px; height: 40px; border-radius: 12px; background: #eef2f8; color: #0f2447;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .kam-lap-icon--danger { background: #fee2e2; color: #dc2626; font-weight: 800; font-size: 18px; }
    .kam-lap-foot { margin: 14px 0 0; font-size: 12px; color: #64748b; }
    .kam-lap-bar-track { width: 100%; height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin-top: 14px; }
    .kam-lap-bar-fill { height: 100%; background: #0f2447; border-radius: 999px; }

    /* Charts Row (2/3 Bar + 1/3 Donut) */
    .kam-lap-charts { display: grid; grid-template-columns: 2fr 1fr; gap: 18px; margin-bottom: 22px; }
    .kam-lap-panel {
        background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px;
        box-shadow: 0 2px 8px rgba(15, 36, 71, 0.04); display: flex; flex-direction: column;
    }
    .kam-lap-panel-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
    .kam-lap-panel-title { margin: 0; font-size: 17px; font-weight: 700; color: #0f2447; }
    .kam-lap-panel-meta { font-size: 12px; color: #94a3b8; }
    .kam-lap-bar-box { position: relative; height: 260px; width: 100%; }
    .kam-lap-empty {
        height: 260px; width: 100%; border: 1.5px dashed #cbd5e1; border-radius: 12px;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        text-align: center; padding: 20px; color: #64748b;
    }
    .kam-lap-donut-wrap { position: relative; height: 190px; display: flex; align-items: center; justify-content: center; margin: 6px 0 14px; }
    .kam-lap-donut-ring {
        width: 150px; height: 150px; border-radius: 50%; border: 16px solid #e2e8f0;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }
    .kam-lap-donut-center {
        position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none;
    }
    .kam-lap-donut-pct { font-size: 26px; font-weight: 800; color: #0f2447; line-height: 1.1; }
    .kam-lap-donut-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
    .kam-lap-legend { display: flex; flex-direction: column; gap: 10px; font-size: 13px; margin-top: auto; }
    .kam-lap-legend-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .kam-lap-legend-left { display: flex; align-items: center; gap: 8px; color: #475569; }
    .kam-lap-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
    .kam-lap-legend-val { font-weight: 700; color: #0f2447; white-space: nowrap; }

    /* Table Panel */
    .kam-lap-table-card {
        background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
        box-shadow: 0 2px 8px rgba(15, 36, 71, 0.04); overflow: hidden;
    }
    .kam-lap-table-head { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; }
    .kam-lap-link { font-size: 13px; font-weight: 600; color: #0f2447; text-decoration: none; }
    .kam-lap-link:hover { text-decoration: underline; }
    .kam-lap-table-wrap { width: 100%; overflow-x: auto; }
    .kam-lap-table { width: 100%; border-collapse: collapse; font-size: 13px; text-align: left; }
    .kam-lap-table thead { background: #0f2447; color: #fff; }
    .kam-lap-table th { padding: 13px 22px; font-weight: 600; font-size: 12px; white-space: nowrap; }
    .kam-lap-table td { padding: 14px 22px; border-bottom: 1px solid #f1f5f9; color: #334155; }
    .kam-lap-table th:last-child, .kam-lap-table td:last-child { text-align: right; }
    .kam-lap-tenant { display: flex; align-items: center; gap: 10px; font-weight: 600; color: #0f2447; }
    .kam-lap-avatar {
        width: 32px; height: 32px; border-radius: 50%; background: #eef2f8; color: #0f2447;
        font-size: 11px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .kam-lap-badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; }
    .kam-lap-badge--valid { background: #0f2447; color: #fff; }
    .kam-lap-badge--pending { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .kam-lap-badge--danger { background: #fee2e2; color: #b91c1c; }

    @media (max-width: 1024px) {
        .kam-lap-cards { grid-template-columns: 1fr; }
        .kam-lap-charts { grid-template-columns: 1fr; }
    }
</style>

<div class="kam-lap">
    {{-- Header --}}
    <div class="kam-lap-header">
        <div>
            <h1 class="kam-lap-title">Laporan Pendapatan</h1>
            <p class="kam-lap-sub">Gambaran keuangan dan metrik hunian untuk Kos Aki Maman.</p>
        </div>

        <form id="filterLaporanForm" method="GET" action="{{ route('admin.laporan') }}" class="kam-lap-actions">
            <select id="periodeSelect" name="periode" class="kam-lap-select">
                <option value="6_bulan" @selected($periodeMode === '6_bulan')>6 Bulan Terakhir</option>
                <option value="12_bulan" @selected($periodeMode === '12_bulan')>12 Bulan Terakhir</option>
                <option value="custom" @selected($periodeMode === 'custom')>Rentang Tanggal</option>
            </select>

            <div id="customDatePopover" class="kam-lap-popover {{ $periodeMode === 'custom' ? '' : 'is-hidden' }}">
                <div style="font-size:12px;font-weight:700;margin-bottom:10px;color:#0f2447;">Pilih Rentang Tanggal</div>
                <label>Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $startDate }}">
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $endDate }}">
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px;">
                    <button type="button" id="closeDatePopover" style="background:none;border:none;font-size:12px;color:#64748b;cursor:pointer;">Tutup</button>
                    <button type="submit" class="kam-lap-btn-pdf" style="padding:6px 12px;font-size:12px;">Terapkan</button>
                </div>
            </div>

            <a href="{{ route('admin.laporan.print', request()->query()) }}" target="_blank" class="kam-lap-btn-pdf">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-8m0 8l-3-3m3 3l3-3M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                </svg>
                <span>Export PDF</span>
            </a>
        </form>
    </div>

    {{-- 3 Kartu Ringkasan --}}
    <div class="kam-lap-cards">
        <div class="kam-lap-card kam-lap-card--gold">
            <div class="kam-lap-card-top">
                <div>
                    <p class="kam-lap-label">Pendapatan Total ({{ $periodeMode === '12_bulan' ? '12 Bulan' : ($periodeMode === 'custom' ? 'Rentang' : '6 Bulan') }})</p>
                    <p class="kam-lap-value">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
                </div>
                <div class="kam-lap-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
            <p class="kam-lap-foot">
                <strong style="color:#b88b14;">{{ $statValid }}</strong> pembayaran valid · unik per tagihan
            </p>
        </div>

        <div class="kam-lap-card kam-lap-card--navy">
            <div class="kam-lap-card-top">
                <div>
                    <p class="kam-lap-label">Rata-Rata Hunian</p>
                    <p class="kam-lap-value">{{ $rataHunian }}%</p>
                </div>
                <div class="kam-lap-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-8 9 8M5 10v10h14V10"/>
                    </svg>
                </div>
            </div>
            <div>
                <div class="kam-lap-bar-track">
                    <div class="kam-lap-bar-fill" style="width: {{ $rataHunian }}%;"></div>
                </div>
                <p class="kam-lap-foot" style="margin-top:8px;">
                    {{ $kamarTerisi }} dari {{ $totalKamar }} kamar terisi · {{ $penghuniAktif }} penghuni aktif
                </p>
            </div>
        </div>

        <div class="kam-lap-card">
            <div class="kam-lap-card-top">
                <div>
                    <p class="kam-lap-label">Perlu Tindak Lanjut</p>
                    <p class="kam-lap-value">{{ $totalTertundaDanBelum }} <span style="font-size:14px;font-weight:500;color:#64748b;">item</span></p>
                </div>
                <div class="kam-lap-icon kam-lap-icon--danger">!</div>
            </div>
            <p class="kam-lap-foot">
                Menunggu: <strong>{{ $statMenunggu }}</strong>  · 
                Belum bayar: <strong>{{ $statBelumBayar }}</strong>  · 
                Terlambat: <strong style="color:#dc2626;">{{ $statTerlambat }}</strong>  · 
                Ditolak: <strong>{{ $statDitolak }}</strong>
            </p>
        </div>
    </div>

    {{-- Bar Chart & Donut Chart Sejajar --}}
    <div class="kam-lap-charts">
        <div class="kam-lap-panel">
            <div class="kam-lap-panel-head">
                <h2 class="kam-lap-panel-title">Pendapatan</h2>
                <span class="kam-lap-panel-meta">{{ $periodeLabel }}</span>
            </div>
            @if($hasChartData)
                <div class="kam-lap-bar-box">
                    <canvas id="chartPendapatan"></canvas>
                </div>
            @else
                <div class="kam-lap-empty">
                    <strong style="color:#334155;font-size:14px;">Belum ada data pemasukan valid</strong>
                    <span style="font-size:12px;margin-top:4px;">Grafik akan muncul otomatis setelah ada pembayaran berstatus valid.</span>
                </div>
            @endif
        </div>

        <div class="kam-lap-panel">
            <div class="kam-lap-panel-head">
                <h2 class="kam-lap-panel-title">Status Pembayaran</h2>
                <span class="kam-lap-panel-meta">{{ $totalStatus }} total</span>
            </div>

            <div class="kam-lap-donut-wrap">
                @if($totalStatus > 0)
                    <canvas id="chartStatus"></canvas>
                    <div class="kam-lap-donut-center">
                        <span class="kam-lap-donut-pct">{{ $pctValid }}%</span>
                        <span class="kam-lap-donut-sub">Valid</span>
                    </div>
                @else
                    <div class="kam-lap-donut-ring">
                        <span class="kam-lap-donut-pct" style="color:#94a3b8;">0%</span>
                        <span class="kam-lap-donut-sub">Belum ada data</span>
                    </div>
                @endif
            </div>

            <div class="kam-lap-legend">
                <div class="kam-lap-legend-row">
                    <span class="kam-lap-legend-left"><span class="kam-lap-dot" style="background:#0f2447;"></span>Valid</span>
                    <span class="kam-lap-legend-val">{{ $pctValid }}% ({{ $statValid }})</span>
                </div>
                <div class="kam-lap-legend-row">
                    <span class="kam-lap-legend-left"><span class="kam-lap-dot" style="background:#d4a82a;"></span>Menunggu / Belum Bayar</span>
                    <span class="kam-lap-legend-val">{{ $pctMenungguBelum }}% ({{ $statMenunggu + $statBelumBayar }})</span>
                </div>
                <div class="kam-lap-legend-row">
                    <span class="kam-lap-legend-left"><span class="kam-lap-dot" style="background:#e11d48;"></span>Terlambat / Ditolak</span>
                    <span class="kam-lap-legend-val" style="color:#dc2626;">{{ $pctTerlambatDitolak }}% ({{ $statTerlambat + $statDitolak }})</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Pembayaran Terkini Full Width --}}
    <div class="kam-lap-table-card">
        <div class="kam-lap-table-head">
            <h2 class="kam-lap-panel-title">Pembayaran Terkini</h2>
            <a href="{{ route('admin.pembayaran') }}" class="kam-lap-link">Lihat Semua</a>
        </div>
        <div class="kam-lap-table-wrap">
            <table class="kam-lap-table">
                <thead>
                    <tr>
                        <th>Nama Penyewa</th>
                        <th>Kamar</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaranTerbaru as $row)
                        @php
                            $nama = $row->nama_penyewa ?? '-';
                            $inisial = collect(explode(' ', trim($nama)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                            $badgeClass = match($row->status) {
                                'valid' => 'kam-lap-badge--valid',
                                'menunggu_verifikasi' => 'kam-lap-badge--pending',
                                default => 'kam-lap-badge--danger',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="kam-lap-tenant">
                                    <span class="kam-lap-avatar">{{ $inisial ?: '?' }}</span>
                                    <span>{{ $nama }}</span>
                                </div>
                            </td>
                            <td>{{ $row->nomor_kamar ?? '-' }}</td>
                            <td style="font-weight:700;color:#0f2447;">Rp {{ number_format((int) $row->nominal, 0, ',', '.') }}</td>
                            <td>{{ $row->tanggal_bayar ? \Carbon\Carbon::parse($row->tanggal_bayar)->translatedFormat('d M Y') : '-' }}</td>
                            <td>
                                <span class="kam-lap-badge {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', ucfirst($row->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:34px;color:#64748b;">
                                Belum ada data pembayaran pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const periodeSelect = document.getElementById('periodeSelect');
    const popover = document.getElementById('customDatePopover');
    const closeBtn = document.getElementById('closeDatePopover');
    const form = document.getElementById('filterLaporanForm');

    periodeSelect?.addEventListener('change', function () {
        if (this.value === 'custom') {
            popover?.classList.remove('is-hidden');
        } else {
            popover?.classList.add('is-hidden');
            form?.submit();
        }
    });

    closeBtn?.addEventListener('click', function () {
        popover?.classList.add('is-hidden');
    });

    @if($hasChartData)
    new Chart(document.getElementById('chartPendapatan').getContext('2d'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($chartValues),
                backgroundColor: '#0f2447',
                hoverBackgroundColor: '#c9a227',
                borderRadius: 6,
                maxBarThickness: 46
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID')
                    }
                }
            }
        }
    });
    @endif

    @if($totalStatus > 0)
    new Chart(document.getElementById('chartStatus').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Valid', 'Menunggu', 'Belum Bayar', 'Terlambat', 'Ditolak'],
            datasets: [{
                data: [{{ $statValid }}, {{ $statMenunggu }}, {{ $statBelumBayar }}, {{ $statTerlambat }}, {{ $statDitolak }}],
                backgroundColor: ['#0f2447', '#d4a82a', '#cbd5e1', '#e11d48', '#94a3b8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '76%',
            plugins: { legend: { display: false } }
        }
    });
    @endif
});
</script>
@endsection

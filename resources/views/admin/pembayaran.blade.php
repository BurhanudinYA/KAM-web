@extends('layouts.admin', ['title' => 'Manajemen Pembayaran'])

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-[#0f2447] tracking-tight">Manajemen Pembayaran</h1>
            <p class="text-sm text-slate-500 mt-1">Memverifikasi dan mengelola siklus penagihan penyewa.</p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <button type="button" onclick="document.getElementById('filter-pembayaran').classList.toggle('hidden')"
                    class="inline-flex items-center gap-2 rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-50">
                <x-admin-icon name="filter" class="w-4 h-4" />
                <span>Filter</span>
            </button>
            <button type="button" onclick="exportPembayaranCsv()"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#0b1f3a] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#14315a]">
                <x-admin-icon name="download" class="w-4 h-4" />
                <span>Export CSV</span>
            </button>
        </div>
    </div>

    <div id="filter-pembayaran" class="{{ ($search !== '' || $statusFilter !== 'semua') ? '' : 'hidden' }} mb-6 rounded-xl border border-stone-200 bg-white p-4">
        <form method="GET" action="{{ route('admin.pembayaran') }}" class="flex flex-wrap gap-3 items-center">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama penyewa, kamar, ID..."
                   class="w-full sm:w-72 rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <select name="status" class="rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white">
                <option value="semua" @selected($statusFilter === 'semua')>Semua Status</option>
                <option value="pending" @selected($statusFilter === 'pending')>Tertunda</option>
                <option value="terlambat" @selected($statusFilter === 'terlambat')>Terlambat</option>
                <option value="lunas" @selected($statusFilter === 'lunas')>Terverifikasi</option>
            </select>
            <button type="submit" class="rounded-lg bg-[#0b1f3a] px-4 py-2 text-sm font-medium text-white">Terapkan</button>
            <a href="{{ route('admin.pembayaran') }}" class="text-sm text-slate-500 hover:underline">Reset</a>
        </form>
    </div>

    @php
        $nominalPending = (float) ($summary['nominal_pending'] ?? 0);
        $nominalLunas = (float) ($summary['total_masuk'] ?? 0);
        $nominalTertunggak = (float) ($summary['nominal_tertunggak'] ?? 0);
        $tertunggakCount = (int) ($summary['tertunggak'] ?? $summary['ditolak'] ?? 0);
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="rounded-xl border border-stone-200 bg-white p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="text-sm font-medium text-slate-600">Verifikasi Tertunda</div>
                <div class="w-9 h-9 rounded-lg bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0">
                    <x-admin-icon name="wallet" class="w-4 h-4" />
                </div>
            </div>
            <div class="mt-3 text-3xl font-bold text-[#0f2447]">{{ $summary['pending'] }}</div>
            <div class="mt-2 text-xs font-medium text-[#0f2447]">
                Rp {{ number_format($nominalPending, 0, ',', '.') }} <span class="text-slate-500 font-normal">untuk ulasan</span>
            </div>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="text-sm font-medium text-slate-600">Diverifikasi Bulan Ini</div>
                <div class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center shrink-0">
                    <x-admin-icon name="occupancy" class="w-4 h-4" />
                </div>
            </div>
            <div class="mt-3 text-3xl font-bold text-[#0f2447]">{{ $summary['lunas'] }}</div>
            <div class="mt-2 text-xs font-medium text-[#0f2447]">
                Rp {{ number_format($nominalLunas, 0, ',', '.') }} <span class="text-slate-500 font-normal">terkumpul</span>
            </div>
        </div>

        <div class="rounded-xl border-2 border-rose-500 bg-white p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="text-sm font-medium text-slate-700">Pembayaran yang Tertunggak</div>
                <div class="w-9 h-9 rounded-lg bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0">
                    <x-admin-icon name="warning" class="w-4 h-4" />
                </div>
            </div>
            <div class="mt-3 text-3xl font-bold text-rose-600">{{ $tertunggakCount }}</div>
            <div class="mt-2 text-xs font-medium text-rose-600">
                Rp {{ number_format($nominalTertunggak, 0, ',', '.') }} <span class="text-slate-500 font-normal">Belum dibayar</span>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white overflow-hidden">
        @if ($payments->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">
                {{ $hasTable ? 'Belum ada data pembayaran yang cocok.' : 'Tabel pembayaran / tagihan belum termigrasi di database.' }}
            </div>
        @else
            <div class="overflow-x-auto">
                <table id="tabel-pembayaran" class="w-full text-sm text-left">
                    <thead class="bg-[#0b1f3a] text-white text-xs font-semibold">
                        <tr>
                            <th class="px-5 py-3.5">Nama Penyewa</th>
                            <th class="px-5 py-3.5">Kamar</th>
                            <th class="px-5 py-3.5">Periode Penagihan</th>
                            <th class="px-5 py-3.5">Jumlah</th>
                            <th class="px-5 py-3.5">Tanggal Diserahkan</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($payments as $row)
                            @php
                                $nama = $row->nama_penyewa ?? $row->nama ?? ('Penyewa #' . ($row->id ?? ''));
                                $inisial = collect(explode(' ', trim($nama)))->take(2)->map(fn($p) => mb_substr($p, 0, 1))->implode('');
                                $kode = $row->kode_pembayaran ?? $row->kode_tagihan ?? ('KOS-' . ($row->id ?? '000'));
                                $kamar = $row->nomor_kamar ?? $row->kamar ?? '-';
                                $periode = $row->periode_penagihan ?? $row->periode ?? $row->bulan_tagihan ?? '-';
                                $nominal = $row->jumlah ?? $row->nominal ?? $row->total ?? null;
                                $tglRaw = $row->tanggal_diserahkan ?? $row->tanggal_bayar ?? $row->created_at ?? null;
                                $status = strtolower((string) ($row->status ?? 'pending'));
                                $isPaid = in_array($status, ['lunas', 'terbayar', 'paid', 'dikonfirmasi', 'terverifikasi'], true);
                                $isLate = in_array($status, ['terlambat', 'overdue', 'tertunggak', 'ditolak', 'gagal', 'batal'], true);
                            @endphp
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-stone-200 text-slate-700 text-xs font-semibold flex items-center justify-center shrink-0">
                                            {{ strtoupper($inisial ?: 'P') }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-[#0f2447] leading-snug">{{ $nama }}</div>
                                            <div class="text-[11px] text-slate-400">ID: {{ $kode }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ $kamar }}</td>
                                <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ $periode }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#0f2447] whitespace-nowrap">
                                    @if (is_numeric($nominal))
                                        <div class="leading-tight">Rp</div>
                                        <div class="leading-tight">{{ number_format((float) $nominal, 0, ',', '.') }}</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                                    @if (! empty($tglRaw))
                                        @php
                                            try {
                                                $dt = \Illuminate\Support\Carbon::parse($tglRaw);
                                                $tglLabel = $dt->translatedFormat('d M Y');
                                                $jamLabel = $dt->format('h:i A');
                                            } catch (\Throwable) {
                                                $tglLabel = (string) $tglRaw;
                                                $jamLabel = '';
                                            }
                                        @endphp
                                        <div class="text-xs font-medium text-slate-700">{{ $tglLabel }}</div>
                                        @if ($jamLabel !== '')
                                            <div class="text-[11px] text-slate-400">{{ $jamLabel }}</div>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($isPaid)
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-slate-600 text-white">Terverifikasi</span>
                                    @elseif ($isLate)
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-rose-100 text-rose-700">Terlambat</span>
                                    @else
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Tertunda</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    @if ($hasId && isset($row->id))
                                        @if ($isPaid)
                                            <button type="button"
                                                    onclick="toggleBayarDetail('bayar-{{ $row->id }}')"
                                                    title="Lihat Detail"
                                                    class="inline-flex w-8 h-8 rounded-lg text-slate-600 hover:bg-stone-100 items-center justify-center">
                                                <x-admin-icon name="search" class="w-4 h-4" />
                                            </button>
                                        @elseif ($isLate)
                                            <form method="POST" action="{{ route('admin.pembayaran.update', $row->id) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="pending">
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-stone-50">
                                                    <x-admin-icon name="bell" class="w-3.5 h-3.5" />
                                                    <span>Kirim Pengingat</span>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.pembayaran.update', $row->id) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="lunas">
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-amber-400 bg-white px-3 py-1.5 text-xs font-medium text-[#0f2447] hover:bg-amber-50">
                                                    <x-admin-icon name="wallet" class="w-3.5 h-3.5 text-amber-600" />
                                                    <span>Verifikasi Pembayaran</span>
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                            @if ($hasId && isset($row->id))
                                <tr id="bayar-{{ $row->id }}" class="hidden bg-stone-50/80">
                                    <td colspan="7" class="px-5 py-3 text-xs text-slate-600">
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <span>ID Transaksi: <strong>#{{ $row->id }}</strong> · Kode: <strong>{{ $kode }}</strong> · Status: <strong class="uppercase">{{ $status }}</strong></span>
                                            <form method="POST" action="{{ route('admin.pembayaran.destroy', $row->id) }}"
                                                  onsubmit="return confirm('Hapus data pembayaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus Data</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3.5 border-t border-stone-100 flex items-center justify-between text-xs text-slate-500">
                <div>Menampilkan 1 hingga {{ $payments->count() }} dari {{ $payments->count() }} hasil</div>
                <div class="flex items-center gap-1">
                    <span class="w-7 h-7 rounded border border-stone-200 flex items-center justify-center text-slate-400"><</span>
                    <span class="w-7 h-7 rounded bg-[#0b1f3a] text-white font-medium flex items-center justify-center">1</span>
                    <span class="w-7 h-7 rounded border border-stone-200 flex items-center justify-center text-slate-400">></span>
                </div>
            </div>
        @endif
    </div>

    <script>
        function toggleBayarDetail(id) {
            const el = document.getElementById(id);
            if (el) el.classList.toggle('hidden');
        }

        function exportPembayaranCsv() {
            const rows = Array.from(document.querySelectorAll('#tabel-pembayaran tr:not([id^="bayar-"])'));
            if (!rows.length) return;

            const csv = rows.map(tr => Array.from(tr.querySelectorAll('th, td'))
                .slice(0, -1)
                .map(cell => '"' + cell.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"')
                .join(',')
            ).join('\n');

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'manajemen-pembayaran.csv';
            a.click();
            URL.revokeObjectURL(url);
        }
    </script>
@endsection

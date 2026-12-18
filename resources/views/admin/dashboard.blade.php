@extends('layouts.admin', ['title' => 'Beranda Admin'])

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-stone-200 p-4">
            <div class="text-xs text-slate-500">Pendapatan Tercatat</div>
            <div class="mt-1 text-2xl font-bold text-[#0f2447]">
                Rp {{ number_format($stats['pendapatan_bulan_ini'], 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white rounded-xl border border-stone-200 p-4">
            <div class="text-xs text-slate-500">Tingkat Hunian</div>
            <div class="mt-1 text-2xl font-bold text-[#0f2447]">{{ $stats['okupansi'] }}%</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['kamar_terisi'] }} / {{ $stats['total_kamar'] }} kamar terisi</div>
        </div>

        <div class="bg-white rounded-xl border border-stone-200 p-4">
            <div class="text-xs text-slate-500">Booking Menunggu</div>
            <div class="mt-1 text-2xl font-bold text-amber-700">{{ $stats['booking_pending'] }}</div>
            <a href="{{ route('admin.booking') }}" class="mt-1 inline-block text-xs text-[#0f2447] underline">Cek antrean</a>
        </div>

        <div class="bg-white rounded-xl border border-stone-200 p-4">
            <div class="text-xs text-slate-500">Verifikasi Pembayaran</div>
            <div class="mt-1 text-2xl font-bold text-amber-700">{{ $stats['pembayaran_pending'] }}</div>
            <a href="{{ route('admin.pembayaran') }}" class="mt-1 inline-block text-xs text-[#0f2447] underline">Tinjau bukti</a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-200 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-[#0f2447]">Pembayaran Terbaru</h2>
            <a href="{{ route('admin.pembayaran') }}" class="text-xs text-slate-600 hover:text-[#0f2447]">Lihat semua</a>
        </div>

        @if ($recentPayments->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                Belum ada data pembayaran yang tampil.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-stone-50 text-stone-600 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3">ID</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($recentPayments as $row)
                            <tr>
                                <td class="px-5 py-3">#{{ $row->id ?? '-' }}</td>
                                <td class="px-5 py-3">{{ $row->status ?? '-' }}</td>
                                <td class="px-5 py-3">{{ $row->created_at ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

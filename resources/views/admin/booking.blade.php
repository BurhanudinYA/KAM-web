@extends('layouts.admin', ['title' => 'Permintaan Pemesanan'])

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-[#0f2447] tracking-tight">Permintaan Pemesanan</h1>
            <p class="text-sm text-slate-500 mt-1">Mengelola permohonan yang masuk untuk Kos Aki Maman.</p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.booking', ['status' => 'pending', 'q' => $search]) }}"
               class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition {{ $statusFilter === 'pending' ? 'border-amber-400 bg-amber-50 text-amber-800' : 'border-stone-200 bg-white text-slate-700 hover:bg-stone-50' }}">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <span>{{ $summary['pending'] }} Tertunda</span>
            </a>

            <a href="{{ route('admin.booking', ['status' => 'dikonfirmasi', 'q' => $search]) }}"
               class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition {{ $statusFilter === 'dikonfirmasi' ? 'border-[#0b1f3a] bg-slate-100 text-[#0f2447]' : 'border-stone-200 bg-white text-slate-500 hover:bg-stone-50' }}">
                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                <span>{{ $summary['dikonfirmasi'] }} Disetujui</span>
            </a>
        </div>
    </div>

    @if ($search !== '' || $statusFilter !== 'semua')
        <div class="mb-5 flex items-center gap-3 text-xs text-slate-500">
            <span>Filter aktif: <strong class="text-slate-700">{{ $statusFilter }}</strong>@if($search !== '') · "{{ $search }}"@endif</span>
            <a href="{{ route('admin.booking') }}" class="text-[#0f2447] font-medium hover:underline">Reset filter</a>
        </div>
    @endif

    @if ($bookings->isEmpty())
        <div class="rounded-xl border border-stone-200 bg-white p-12 text-center text-sm text-slate-500">
            {{ $hasTable ? 'Belum ada permintaan pemesanan yang cocok.' : 'Tabel booking belum termigrasi di database.' }}
        </div>
    @else
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
            @foreach ($bookings as $row)
                @php
                    $nama = $row->nama_pemesan ?? $row->nama_penyewa ?? $row->nama ?? ('Pemohon #' . ($row->id ?? ''));
                    $inisial = collect(explode(' ', trim($nama)))->take(2)->map(fn($p) => mb_substr($p, 0, 1))->implode('');
                    $kontak = $row->no_hp ?? $row->telepon ?? $row->email ?? '-';
                    $kamar = $row->nomor_kamar ?? $row->kamar ?? '-';
                    $tglMasuk = $row->tanggal_masuk ?? $row->tgl_masuk ?? $row->check_in ?? '-';
                    $catatan = $row->catatan ?? $row->keterangan ?? $row->catatan_pemohon ?? '';
                    $status = strtolower((string) ($row->status ?? 'pending'));
                    $isApproved = in_array($status, ['dikonfirmasi', 'confirmed', 'disetujui'], true);
                    $isRejected = in_array($status, ['dibatalkan', 'cancelled', 'ditolak'], true);
                @endphp

                <div class="rounded-xl border border-stone-200 border-t-4 border-t-amber-400 bg-white p-6 shadow-xs flex flex-col justify-between gap-5">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-12 h-12 rounded-full bg-stone-200 text-slate-700 text-sm font-semibold flex items-center justify-center shrink-0">
                                    {{ strtoupper($inisial ?: 'P') }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-lg font-semibold text-[#0f2447] truncate">{{ $nama }}</div>
                                    <div class="text-xs text-slate-500 truncate mt-0.5">{{ $kontak }}</div>
                                </div>
                            </div>

                            @if ($isApproved)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#0b1f3a] px-3 py-1 text-xs font-medium text-white shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    Disetujui
                                </span>
                            @elseif ($isRejected)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 border border-rose-200 px-3 py-1 text-xs font-medium text-rose-700 shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-xs font-medium text-amber-800 shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                    Tertunda
                                </span>
                            @endif
                        </div>

                        <div class="mt-5 rounded-xl bg-stone-100/80 px-4 py-3.5 grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Kamar Yang Diminta</div>
                                <div class="mt-1 flex items-center gap-1.5 text-sm font-semibold text-slate-800">
                                    <x-admin-icon name="bed" class="w-4 h-4 text-slate-500 shrink-0" />
                                    <span class="truncate">{{ $kamar }}</span>
                                </div>
                            </div>
                            <div>
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Pindah Masuk</div>
                                <div class="mt-1 flex items-center gap-1.5 text-sm font-semibold text-slate-800">
                                    <x-admin-icon name="calendar" class="w-4 h-4 text-slate-500 shrink-0" />
                                    <span class="truncate">{{ $tglMasuk }}</span>
                                </div>
                            </div>
                        </div>

                        @if (! empty($catatan))
                            <div class="mt-3.5 flex items-start gap-2 text-xs text-slate-500">
                                <span class="w-3.5 h-3.5 rounded-full border border-amber-400 text-amber-600 inline-flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">i</span>
                                <span>{{ $catatan }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2.5 pt-1">
                        @if ($hasId && isset($row->id))
                            <form method="POST" action="{{ route('admin.booking.update', $row->id) }}" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="dikonfirmasi">
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#0b1f3a] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#14315a] transition">
                                    <span>✓</span>
                                    <span>Terima</span>
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.booking.update', $row->id) }}" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="dibatalkan">
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-rose-300 bg-white px-4 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-50 transition">
                                    <span>✕</span>
                                    <span>Tolak</span>
                                </button>
                            </form>

                            <button type="button"
                                    onclick="toggleBookingDetail('detail-{{ $row->id }}')"
                                    title="Lihat Detail"
                                    class="w-11 h-10 rounded-lg border border-stone-200 bg-white text-slate-600 hover:bg-stone-50 flex items-center justify-center shrink-0 transition">
                                <x-admin-icon name="search" class="w-4 h-4" />
                            </button>
                        @endif
                    </div>

                    @if ($hasId && isset($row->id))
                        <div id="detail-{{ $row->id }}" class="hidden rounded-lg border border-stone-200 bg-stone-50 p-3.5 text-xs text-slate-600 space-y-1.5">
                            <div class="flex justify-between"><span>ID Booking</span><strong class="text-slate-800">#{{ $row->id }}</strong></div>
                            <div class="flex justify-between"><span>Kontak</span><strong class="text-slate-800">{{ $kontak }}</strong></div>
                            <div class="flex justify-between"><span>Status Saat Ini</span><strong class="text-slate-800 uppercase">{{ $status }}</strong></div>
                            <div class="pt-2 flex justify-end">
                                <form method="POST" action="{{ route('admin.booking.destroy', $row->id) }}"
                                      onsubmit="return confirm('Hapus permintaan pemesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus Data</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <script>
        function toggleBookingDetail(id) {
            const el = document.getElementById(id);
            if (el) el.classList.toggle('hidden');
        }
    </script>
@endsection

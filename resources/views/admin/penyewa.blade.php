@extends('layouts.admin', ['title' => 'Daftar Penyewa'])

@section('content')
    @php
        $totalKamar = $summary['total_kamar'] ?? 0;
        $kamarTerisi = $summary['kamar_terisi'] ?? 0;
        $okupansi = $summary['tingkat_hunian'] ?? ($totalKamar > 0 ? (int) round(($kamarTerisi / $totalKamar) * 100) : 0);
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Penyewa</h1>
            <p class="text-sm text-slate-500 mt-0.5">Mengelola penghuni saat ini dan calon penghuni di semua properti.</p>
        </div>

        <div class="flex items-center gap-2.5">
            <button type="button" onclick="document.getElementById('filter-bar').classList.toggle('hidden')"
                    class="inline-flex items-center gap-2 rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-50">
                <x-admin-icon name="filter" class="w-4 h-4" />
                <span>Filter</span>
            </button>
            <button type="button" onclick="document.getElementById('modal-tambah-penyewa').classList.toggle('hidden')"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#0b1f3a] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#14315a]">
                <x-admin-icon name="user-plus" class="w-4 h-4" />
                <span>Tambahkan Penyewa</span>
            </button>
        </div>
    </div>

    <div id="filter-bar" class="{{ ($search !== '' || $statusFilter !== 'semua') ? '' : 'hidden' }} mb-6 rounded-xl border border-stone-200 bg-white p-4">
        <form method="GET" action="{{ route('admin.penyewa') }}" class="flex flex-wrap gap-3 items-center">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, no HP, email..."
                   class="w-full sm:w-72 rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <select name="status" class="rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white">
                <option value="semua" @selected($statusFilter === 'semua')>Semua Status</option>
                <option value="aktif" @selected($statusFilter === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($statusFilter === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="rounded-lg bg-[#0b1f3a] px-4 py-2 text-sm font-medium text-white">Terapkan</button>
            <a href="{{ route('admin.penyewa') }}" class="text-sm text-slate-500 hover:underline">Reset</a>
        </form>
    </div>

    <div id="modal-tambah-penyewa" class="{{ $errors->any() ? '' : 'hidden' }} mb-6 rounded-xl border border-stone-200 bg-white p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-[#0b1f3a]">Tambah Penyewa Baru</h2>
            <button type="button" onclick="document.getElementById('modal-tambah-penyewa').classList.add('hidden')"
                    class="text-xs text-slate-500 hover:text-slate-800">Tutup</button>
        </div>

        @if ($errors->any())
            <div class="mb-3 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.penyewa.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @csrf
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" required
                   class="rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="No. HP / WhatsApp"
                   class="rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                   class="rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <div class="flex gap-2">
                <select name="status" class="flex-1 rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white">
                    <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                </select>
                <button type="submit" class="rounded-lg bg-[#0b1f3a] px-4 py-2 text-sm font-medium text-white whitespace-nowrap">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="rounded-xl border border-stone-200 bg-white p-5">
            <div class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                <x-admin-icon name="users" class="w-3.5 h-3.5 text-slate-600" />
                <span>Jumlah Penyewa</span>
            </div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $summary['total'] }}</div>
        </div>

        <div class="rounded-xl border-2 border-amber-400 bg-white p-5">
            <div class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-amber-700">
                <x-admin-icon name="user-check" class="w-3.5 h-3.5 text-amber-700" />
                <span>Penghuni Baru</span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold text-slate-900">{{ $summary['baru_bulan_ini'] }}</span>
                <span class="text-xs text-slate-500">this month</span>
            </div>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5">
            <div class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                <x-admin-icon name="alert-circle" class="w-3.5 h-3.5 text-rose-600" />
                <span>Pembayaran Terlambat</span>
            </div>
            <div class="mt-2 text-3xl font-bold text-rose-600">{{ $summary['tertunggak'] }}</div>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5">
            <div class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                <x-admin-icon name="occupancy" class="w-3.5 h-3.5 text-slate-600" />
                <span>Tingkat Hunian</span>
            </div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $okupansi }}%</div>
        </div>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white overflow-hidden">
        <div class="px-5 py-3.5 border-b border-stone-100 flex items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.penyewa') }}" class="relative flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <x-admin-icon name="search" class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none" />
                <input id="tabel-search" type="text" name="q" value="{{ $search }}" placeholder="Cari tabel..."
                       class="w-56 sm:w-64 rounded-lg border border-stone-200 pl-9 pr-3 py-1.5 text-sm focus:outline-none focus:border-[#0b1f3a]">
            </form>

            <div class="flex items-center gap-1.5">
                <button type="button" onclick="exportPenyewaCsv()" title="Export CSV"
                        class="w-8 h-8 rounded-lg text-slate-600 hover:bg-stone-100 hover:text-slate-900 flex items-center justify-center transition">
                    <x-admin-icon name="download" class="w-[18px] h-[18px]" />
                </button>
                <button type="button" onclick="window.print()" title="Cetak"
                        class="w-8 h-8 rounded-lg text-slate-600 hover:bg-stone-100 hover:text-slate-900 flex items-center justify-center transition">
                    <x-admin-icon name="print" class="w-[18px] h-[18px]" />
                </button>
            </div>
        </div>

        @if ($tenants->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">
                {{ $hasTable ? 'Belum ada data penyewa yang cocok.' : 'Tabel penyewa belum termigrasi di database.' }}
            </div>
        @else
            <div class="overflow-x-auto">
                <table id="tabel-penyewa" class="w-full text-sm text-left">
                    <thead class="bg-[#0b1f3a] text-white text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Info Penyewa</th>
                            <th class="px-5 py-3.5">Kamar</th>
                            <th class="px-5 py-3.5">Kontak</th>
                            <th class="px-5 py-3.5">Tanggal Pindah</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($tenants as $index => $row)
                            @php
                                $nama = $row->nama_lengkap ?? $row->nama ?? ('Penyewa #' . ($row->id ?? ''));
                                $inisial = collect(explode(' ', trim($nama)))->take(2)->map(fn($p) => mb_substr($p, 0, 1))->implode('');
                                $kontak = $row->no_hp ?? $row->telepon ?? '-';
                                $email = $row->email ?? '';
                                $status = strtolower((string) ($row->status ?? 'aktif'));
                                $tanggalPindah = $row->tanggal_pindah ?? $row->tgl_keluar ?? '-';
                                $highlightRow = $index === 1;
                            @endphp
                            <tr class="hover:bg-stone-50/70 {{ $highlightRow ? 'border-l-4 border-l-amber-400 bg-amber-50/20' : '' }}">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-stone-200 text-slate-700 text-xs font-semibold flex items-center justify-center shrink-0">
                                            {{ strtoupper($inisial ?: 'P') }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-900 flex items-center">
                                                <span>{{ $nama }}</span>
                                                @if ($highlightRow)
                                                    <x-admin-icon name="star" class="w-3.5 h-3.5 text-amber-500 ml-1" />
                                                @endif
                                            </div>
                                            <div class="text-xs text-slate-400">ID: T-{{ str_pad((string) ($row->id ?? 0), 5, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-medium text-slate-800">{{ $row->nomor_kamar ?? $row->kamar ?? '-' }}</div>
                                    <div class="text-xs text-slate-400">{{ $row->tipe_kamar ?? 'Standard' }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="text-slate-700">{{ $kontak }}</div>
                                    @if ($email !== '')
                                        <div class="text-xs text-slate-400">{{ $email }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                                    {{ $tanggalPindah }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($status === 'aktif')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">Terbayar</span>
                                    @elseif (in_array($status, ['terlambat', 'tertunggak'], true))
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700">Terlambat</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-stone-100 text-stone-600">Tertunda</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    @if ($hasId && isset($row->id))
                                        <form method="POST" action="{{ route('admin.penyewa.update', $row->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status === 'aktif' ? 'nonaktif' : 'aktif' }}">
                                            <button type="submit" class="text-xs px-2.5 py-1 rounded border border-stone-300 hover:bg-stone-50">
                                                {{ $status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.penyewa.destroy', $row->id) }}" class="inline"
                                              onsubmit="return confirm('Hapus data penyewa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs px-2.5 py-1 rounded border border-rose-200 text-rose-700 hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3.5 border-t border-stone-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-500">
                <div>
                    Menampilkan 1 hingga {{ $tenants->count() }} dari {{ $summary['total'] }} entri
                </div>
                <div class="flex items-center gap-1">
                    <span class="px-3 py-1.5 rounded border border-stone-200 text-slate-400">Sebelumnya</span>
                    <span class="px-3 py-1.5 rounded bg-[#0b1f3a] text-white font-semibold">1</span>
                    <span class="px-3 py-1.5 rounded border border-stone-200 text-slate-400">Berikutnya</span>
                </div>
            </div>
        @endif
    </div>

    <script>
        function exportPenyewaCsv() {
            const rows = Array.from(document.querySelectorAll('#tabel-penyewa tr'));
            const csv = rows.map(tr => Array.from(tr.querySelectorAll('th, td'))
                .slice(0, -1)
                .map(cell => '"' + cell.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"')
                .join(',')
            ).join('\n');

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'daftar-penyewa.csv';
            a.click();
            URL.revokeObjectURL(url);
        }
    </script>
@endsection

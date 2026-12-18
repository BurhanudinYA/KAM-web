@extends('layouts.admin', ['title' => 'Kelola Penyewa'])

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-stone-200 p-4">
            <div class="text-xs text-slate-500">Total Penyewa</div>
            <div class="mt-1 text-2xl font-bold text-[#0f2447]">{{ $summary['total'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-stone-200 p-4">
            <div class="text-xs text-slate-500">Penghuni Aktif</div>
            <div class="mt-1 text-2xl font-bold text-emerald-700">{{ $summary['aktif'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-stone-200 p-4">
            <div class="text-xs text-slate-500">Baru Bulan Ini</div>
            <div class="mt-1 text-2xl font-bold text-[#0f2447]">{{ $summary['baru_bulan_ini'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-stone-200 p-4">
            <div class="text-xs text-slate-500">Tagihan Tertunggak</div>
            <div class="mt-1 text-2xl font-bold text-amber-700">{{ $summary['tertunggak'] }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-stone-200 overflow-hidden">
            <div class="p-4 border-b border-stone-200 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('admin.penyewa') }}" class="flex flex-wrap gap-2 flex-1">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, HP, email..."
                           class="w-full sm:w-64 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:outline-none focus:border-[#0f2447]">
                    <select name="status" class="rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white">
                        <option value="semua" @selected($statusFilter === 'semua')>Semua Status</option>
                        <option value="aktif" @selected($statusFilter === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($statusFilter === 'nonaktif')>Nonaktif</option>
                    </select>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#0f2447] text-white text-sm font-medium">
                        Filter
                    </button>
                </form>
            </div>

            @if ($tenants->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">
                    {{ $hasTable ? 'Belum ada data penyewa yang cocok.' : 'Tabel penyewa belum termigrasi di database.' }}
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-stone-50 text-stone-600 text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3">Penyewa</th>
                                <th class="px-4 py-3">Kontak</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($tenants as $row)
                                @php
                                    $nama = $row->nama_lengkap ?? $row->nama ?? ('Penyewa #' . ($row->id ?? ''));
                                    $kontak = $row->no_hp ?? $row->telepon ?? $row->email ?? '-';
                                    $status = strtolower((string) ($row->status ?? 'aktif'));
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 font-medium text-[#0f2447]">{{ $nama }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $kontak }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
                                            {{ $row->status ?? 'aktif' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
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
            @endif
        </div>

        <div class="bg-white rounded-xl border border-stone-200 p-5 h-fit">
            <h2 class="text-sm font-semibold text-[#0f2447] mb-4">Tambah Penyewa</h2>

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.penyewa.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required
                           class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                           class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white">
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-lg bg-[#0f2447] text-white text-sm font-medium">
                    Simpan Penyewa
                </button>
            </form>
        </div>
    </div>
@endsection

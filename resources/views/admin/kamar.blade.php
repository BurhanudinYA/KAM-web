@extends('layouts.admin', ['title' => 'Daftar Kamar'])

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#0f2447] tracking-tight">Daftar Kamar</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola dan pantau semua status dan detail kamar.</p>
        </div>

        <button type="button" onclick="document.getElementById('form-tambah-kamar').classList.toggle('hidden')"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0b1f3a] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#14315a] shrink-0">
            <span>+ Tambah Ruangan Baru</span>
        </button>
    </div>

    <div id="form-tambah-kamar" class="{{ $errors->any() ? '' : 'hidden' }} mb-6 rounded-xl border border-stone-200 bg-white p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-[#0f2447]">Tambah Ruangan Baru</h2>
            <button type="button" onclick="document.getElementById('form-tambah-kamar').classList.add('hidden')"
                    class="text-xs text-slate-500 hover:text-slate-800">Tutup</button>
        </div>

        @if ($errors->any())
            <div class="mb-3 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.kamar.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            @csrf
            <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}" placeholder="Nama/No (cth: Kamar A1)" required
                   class="rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <input type="text" name="tipe" value="{{ old('tipe') }}" placeholder="Tipe (Deluxe / Medium / Premium)"
                   class="rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <input type="number" name="harga" value="{{ old('harga') }}" placeholder="Harga/Bulan" min="0"
                   class="rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <input type="text" name="fasilitas" value="{{ old('fasilitas') }}" placeholder="AC, WiFi, TV, Meja"
                   class="rounded-lg border border-stone-300 px-3 py-2 text-sm">
            <div class="flex gap-2">
                <select name="status" class="flex-1 rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white">
                    <option value="tersedia" @selected(old('status', 'tersedia') === 'tersedia')>Tersedia</option>
                    <option value="terisi" @selected(old('status') === 'terisi')>Terisi</option>
                    <option value="pemeliharaan" @selected(old('status') === 'pemeliharaan')>Pemeliharaan</option>
                </select>
                <button type="submit" class="rounded-lg bg-[#0b1f3a] px-4 py-2 text-sm font-medium text-white whitespace-nowrap">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="rounded-xl border border-stone-200 bg-white p-5 flex items-start justify-between">
            <div>
                <div class="text-sm font-medium text-slate-600">Total Kamar</div>
                <div class="mt-3 text-3xl font-bold text-[#0f2447]">{{ $summary['total'] }}</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-slate-100 text-[#0f2447] flex items-center justify-center shrink-0">
                <x-admin-icon name="bed" class="w-5 h-5" />
            </div>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5 flex items-start justify-between">
            <div>
                <div class="text-sm font-medium text-slate-600">Terisi</div>
                <div class="mt-3 text-3xl font-bold text-[#0f2447]">{{ $summary['terisi'] }}</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-slate-100 text-[#0f2447] flex items-center justify-center shrink-0">
                <x-admin-icon name="users" class="w-5 h-5" />
            </div>
        </div>

        <div class="rounded-xl border-2 border-amber-400 bg-white p-5 flex items-start justify-between">
            <div>
                <div class="text-sm font-medium text-slate-700">Tersedia</div>
                <div class="mt-3 text-3xl font-bold text-[#0f2447]">{{ $summary['tersedia'] }}</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center shrink-0">
                <x-admin-icon name="occupancy" class="w-5 h-5" />
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white overflow-hidden">
        @if ($rooms->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">
                {{ $hasTable ? 'Belum ada data kamar yang cocok.' : 'Tabel kamar belum termigrasi di database.' }}
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#0b1f3a] text-white text-xs font-semibold">
                        <tr>
                            <th class="px-5 py-3.5">Nama Kamar</th>
                            <th class="px-5 py-3.5">Tipe</th>
                            <th class="px-5 py-3.5">Harga/Bulan</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Fasilitas</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($rooms as $room)
                            @php
                                $nama = $room->nama_kamar ?? $room->nomor_kamar ?? $room->kode_kamar ?? ('Kamar #' . ($room->id ?? ''));
                                $tipe = $room->tipe_kamar ?? $room->tipe ?? 'Standard';
                                $harga = $room->harga_bulanan ?? $room->harga ?? null;
                                $status = strtolower((string) ($room->status ?? 'tersedia'));
                                $fasilitasRaw = strtolower((string) ($room->fasilitas ?? ''));
                                $showAc = str_contains($fasilitasRaw, 'ac') || $fasilitasRaw === '';
                                $showWifi = str_contains($fasilitasRaw, 'wifi') || $fasilitasRaw === '';
                                $showTv = str_contains($fasilitasRaw, 'tv') || $fasilitasRaw === '';
                                $showDesk = str_contains($fasilitasRaw, 'meja') || str_contains($fasilitasRaw, 'desk');
                            @endphp
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-9 rounded-md bg-[#e6e2d8] border border-stone-200 flex items-center justify-center text-[#0f2447] shrink-0">
                                            <x-admin-icon name="bed" class="w-4 h-4" />
                                        </div>
                                        <span class="font-semibold text-[#0f2447]">{{ $nama }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $tipe }}</td>
                                <td class="px-5 py-3.5 font-medium text-slate-800 whitespace-nowrap">
                                    {{ is_numeric($harga) ? 'Rp ' . number_format((float) $harga, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @if (in_array($status, ['terisi', 'ditempati', 'occupied'], true))
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-[#0b1f3a] text-white">Terisi</span>
                                    @elseif ($status === 'tersedia')
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-amber-400 text-[#0f2447]">Tersedia</span>
                                    @else
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-stone-200 text-slate-700">Pemeliharaan</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2 text-slate-600" title="{{ $room->fasilitas ?? 'Fasilitas standar' }}">
                                        @if ($showAc)
                                            <span class="text-[11px] px-1.5 py-0.5 rounded bg-stone-100">AC</span>
                                        @endif
                                        @if ($showWifi)
                                            <span class="text-[11px] px-1.5 py-0.5 rounded bg-stone-100">WiFi</span>
                                        @endif
                                        @if ($showTv)
                                            <span class="text-[11px] px-1.5 py-0.5 rounded bg-stone-100">TV</span>
                                        @endif
                                        @if ($showDesk)
                                            <span class="text-[11px] px-1.5 py-0.5 rounded bg-stone-100">Meja</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right relative">
                                    @if ($hasId && isset($room->id))
                                        <details class="inline-block text-left">
                                            <summary class="list-none cursor-pointer w-8 h-8 rounded-lg hover:bg-stone-100 flex items-center justify-center text-slate-600 font-bold select-none">
                                                ⋮
                                            </summary>
                                            <div class="absolute right-5 mt-1 w-40 rounded-lg border border-stone-200 bg-white shadow-md py-1 z-20">
                                                <form method="POST" action="{{ route('admin.kamar.update', $room->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $status === 'tersedia' ? 'pemeliharaan' : 'tersedia' }}">
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-xs text-slate-700 hover:bg-stone-50">
                                                        {{ $status === 'tersedia' ? 'Set Pemeliharaan' : 'Set Tersedia' }}
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.kamar.destroy', $room->id) }}"
                                                      onsubmit="return confirm('Hapus kamar ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full text-left px-3 py-2 text-xs text-rose-600 hover:bg-rose-50">
                                                        Hapus Kamar
                                                    </button>
                                                </form>
                                            </div>
                                        </details>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3.5 border-t border-stone-100 flex items-center justify-between text-xs text-slate-500">
                <div>Menampilkan 1 hingga {{ $rooms->count() }} dari {{ $summary['total'] }} kamar</div>
                <div class="flex items-center gap-1.5">
                    <span class="w-7 h-7 rounded border border-stone-200 flex items-center justify-center text-slate-400"><</span>
                    <span class="w-7 h-7 rounded border border-stone-200 flex items-center justify-center text-slate-400">></span>
                </div>
            </div>
        @endif
    </div>
@endsection

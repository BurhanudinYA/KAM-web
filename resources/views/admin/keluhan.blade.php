@extends('layouts.admin')

@section('title', 'Keluhan Penyewa - Kos Aki Maman')

@section('content')
<style>
    .kam-page { color: #0f2447; }
    .kam-page * { box-sizing: border-box; }
    .kam-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 22px; }
    .kam-title { margin: 0; font-size: 26px; font-weight: 800; color: #0f2447; }
    .kam-sub { margin: 4px 0 0; font-size: 13px; color: #64748b; }
    .kam-alert { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 18px; }
    .kam-cards { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
    .kam-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; box-shadow: 0 2px 8px rgba(15,36,71,.04); }
    .kam-card--gold { border: 2px solid #e5c158; }
    .kam-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; margin: 0; }
    .kam-val { font-size: 26px; font-weight: 800; color: #0f2447; margin: 6px 0 0; }
    .kam-filters { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
    .kam-pill { text-decoration: none; font-size: 12px; font-weight: 600; padding: 7px 14px; border-radius: 999px; border: 1px solid #cbd5e1; color: #475569; background: #fff; }
    .kam-pill--active { background: #0f2447; color: #fff; border-color: #0f2447; }
    .kam-list { display: flex; flex-direction: column; gap: 14px; }
    .kam-item { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; box-shadow: 0 2px 8px rgba(15,36,71,.04); }
    .kam-item-top { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
    .kam-item-title { margin: 0; font-size: 16px; font-weight: 700; color: #0f2447; }
    .kam-meta { font-size: 12px; color: #64748b; margin-top: 3px; }
    .kam-desc { font-size: 13px; color: #334155; line-height: 1.55; margin: 0 0 14px; }
    .kam-badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: capitalize; }
    .kam-badge--menunggu { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .kam-badge--ditanggapi { background: #e0f2fe; color: #075985; }
    .kam-badge--selesai { background: #0f2447; color: #fff; }
    .kam-form { border-top: 1px solid #f1f5f9; padding-top: 14px; display: flex; flex-direction: column; gap: 10px; }
    .kam-textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; font-size: 13px; color: #0f2447; resize: vertical; min-height: 70px; }
    .kam-form-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 10px; }
    .kam-select { border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 13px; font-weight: 600; color: #0f2447; background: #fff; }
    .kam-btn { background: #0f2447; color: #fff; border: none; border-radius: 10px; padding: 8px 16px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .kam-btn:hover { background: #183566; }
    .kam-empty { background: #fff; border: 1.5px dashed #cbd5e1; border-radius: 16px; padding: 40px 20px; text-align: center; color: #64748b; font-size: 14px; }
    @media (max-width: 900px) { .kam-cards { grid-template-columns: repeat(2, 1fr); } }
</style>

<div class="kam-page">
    <div class="kam-head">
        <div>
            <h1 class="kam-title">Keluhan Penyewa</h1>
            <p class="kam-sub">Kelola dan tanggapi laporan/keluhan dari penghuni Kos Aki Maman.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="kam-alert">{{ session('success') }}</div>
    @endif

    <div class="kam-cards">
        <div class="kam-card kam-card--gold">
            <p class="kam-label">Total Keluhan</p>
            <p class="kam-val">{{ $statistik['total'] }}</p>
        </div>
        <div class="kam-card">
            <p class="kam-label">Menunggu Tanggapan</p>
            <p class="kam-val" style="color:#b45309;">{{ $statistik['menunggu'] }}</p>
        </div>
        <div class="kam-card">
            <p class="kam-label">Ditanggapi</p>
            <p class="kam-val" style="color:#0369a1;">{{ $statistik['ditanggapi'] }}</p>
        </div>
        <div class="kam-card">
            <p class="kam-label">Selesai</p>
            <p class="kam-val">{{ $statistik['selesai'] }}</p>
        </div>
    </div>

    <div class="kam-filters">
        @foreach(['semua' => 'Semua', 'menunggu' => 'Menunggu', 'ditanggapi' => 'Ditanggapi', 'selesai' => 'Selesai'] as $key => $label)
            <a href="{{ route('admin.keluhan', ['status' => $key]) }}"
               class="kam-pill {{ $filterStatus === $key ? 'kam-pill--active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="kam-list">
        @forelse($keluhanList as $item)
            @php
                $badge = match($item->status) {
                    'selesai' => 'kam-badge--selesai',
                    'ditanggapi' => 'kam-badge--ditanggapi',
                    default => 'kam-badge--menunggu',
                };
            @endphp
            <div class="kam-item">
                <div class="kam-item-top">
                    <div>
                        <h3 class="kam-item-title">{{ $item->judul ?? 'Tanpa Judul' }}</h3>
                        <div class="kam-meta">
                            Penyewa: <strong>{{ $item->nama_penyewa ?? '-' }}</strong>
                            @if(!empty($item->kategori)) · Kategori: <strong>{{ $item->kategori }}</strong> @endif
                        </div>
                    </div>
                    <span class="kam-badge {{ $badge }}">{{ str_replace('_', ' ', $item->status ?? 'menunggu') }}</span>
                </div>

                <p class="kam-desc">{{ $item->deskripsi ?? '-' }}</p>

                <form method="POST" action="{{ route('admin.keluhan.tanggapi', $item->id_keluhan) }}" class="kam-form">
                    @csrf
                    @method('PUT')
                    <textarea name="tanggapan" class="kam-textarea" placeholder="Tulis tanggapan admin di sini..." required>{{ old('tanggapan', $item->tanggapan) }}</textarea>
                    <div class="kam-form-row">
                        <select name="status" class="kam-select">
                            <option value="menunggu" @selected($item->status === 'menunggu')>Menunggu Tanggapan</option>
                            <option value="ditanggapi" @selected($item->status === 'ditanggapi')>Ditanggapi</option>
                            <option value="selesai" @selected($item->status === 'selesai')>Selesai</option>
                        </select>
                        <button type="submit" class="kam-btn">Simpan Tanggapan</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="kam-empty">
                <strong style="display:block;color:#334155;margin-bottom:4px;">Belum ada keluhan</strong>
                Data keluhan dari penyewa akan tampil di sini.
            </div>
        @endforelse
    </div>
</div>
@endsection

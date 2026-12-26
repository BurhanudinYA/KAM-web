@extends('layouts.admin')

@section('title', 'Aturan Kos - Kos Aki Maman')

@section('content')
<style>
    .kam-page { color: #0f2447; }
    .kam-page * { box-sizing: border-box; }
    .kam-head { margin-bottom: 22px; }
    .kam-title { margin: 0; font-size: 26px; font-weight: 800; color: #0f2447; }
    .kam-sub { margin: 4px 0 0; font-size: 13px; color: #64748b; }
    .kam-alert { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 18px; }
    .kam-add-card { background: #fff; border: 2px solid #e5c158; border-radius: 16px; padding: 20px; margin-bottom: 22px; box-shadow: 0 2px 8px rgba(15,36,71,.04); }
    .kam-add-title { margin: 0 0 10px; font-size: 15px; font-weight: 700; color: #0f2447; }
    .kam-textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; font-size: 13px; color: #0f2447; resize: vertical; min-height: 76px; }
    .kam-btn { background: #0f2447; color: #fff; border: none; border-radius: 10px; padding: 9px 16px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .kam-btn:hover { background: #183566; }
    .kam-btn--danger { background: #fee2e2; color: #b91c1c; }
    .kam-btn--danger:hover { background: #fecaca; }
    .kam-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .kam-rule { background: #fff; border: 1px solid #e2e8f0; border-top: 3px solid #0f2447; border-radius: 16px; padding: 18px; box-shadow: 0 2px 8px rgba(15,36,71,.04); display: flex; flex-direction: column; gap: 12px; }
    .kam-rule-no { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #b88b14; }
    .kam-actions { display: flex; justify-content: flex-end; gap: 8px; }
    .kam-empty { grid-column: 1 / -1; background: #fff; border: 1.5px dashed #cbd5e1; border-radius: 16px; padding: 40px 20px; text-align: center; color: #64748b; font-size: 14px; }
    @media (max-width: 900px) { .kam-grid { grid-template-columns: 1fr; } }
</style>

<div class="kam-page">
    <div class="kam-head">
        <h1 class="kam-title">Aturan dan Pedoman Kos</h1>
        <p class="kam-sub">Kelola peraturan yang berlaku bagi seluruh penghuni Kos Aki Maman.</p>
    </div>

    @if(session('success'))
        <div class="kam-alert">{{ session('success') }}</div>
    @endif

    {{-- Form Tambah Aturan Baru --}}
    <div class="kam-add-card">
        <h2 class="kam-add-title">+ Tambah Aturan Baru</h2>
        <form method="POST" action="{{ route('admin.aturan.store') }}">
            @csrf
            <textarea name="isi_aturan" class="kam-textarea" placeholder="Contoh: Jam tenang diberlakukan mulai pukul 22.00 hingga 05.00 WIB..." required>{{ old('isi_aturan') }}</textarea>
            <div style="display:flex;justify-content:flex-end;margin-top:10px;">
                <button type="submit" class="kam-btn">Simpan Aturan</button>
            </div>
        </form>
    </div>

    {{-- Daftar Aturan Kos --}}
    <div class="kam-grid">
        @forelse($aturanList as $index => $aturan)
            <div class="kam-rule">
                <span class="kam-rule-no">Aturan #{{ $index + 1 }}</span>

                <form method="POST" action="{{ route('admin.aturan.update', $aturan->id_aturan) }}" style="display:flex;flex-direction:column;gap:10px;">
                    @csrf
                    @method('PUT')
                    <textarea name="isi_aturan" class="kam-textarea" required>{{ $aturan->isi_aturan }}</textarea>
                    <div class="kam-actions">
                        <button type="submit" class="kam-btn">Perbarui</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.aturan.destroy', $aturan->id_aturan) }}" onsubmit="return confirm('Hapus aturan ini?');" style="display:flex;justify-content:flex-end;margin-top:-44px;margin-right:100px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="kam-btn kam-btn--danger">Hapus</button>
                </form>
            </div>
        @empty
            <div class="kam-empty">
                <strong style="display:block;color:#334155;margin-bottom:4px;">Belum ada aturan kos</strong>
                Tambahkan aturan baru melalui form di atas.
            </div>
        @endforelse
    </div>
</div>
@endsection

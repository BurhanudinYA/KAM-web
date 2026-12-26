@extends('layouts.admin')

@section('title', 'Pengaturan Admin - Kos Aki Maman')

@section('content')
<style>
    .kam-page { color: #0f2447; }
    .kam-page * { box-sizing: border-box; }
    .kam-head { margin-bottom: 22px; }
    .kam-title { margin: 0; font-size: 26px; font-weight: 800; color: #0f2447; }
    .kam-sub { margin: 4px 0 0; font-size: 13px; color: #64748b; }
    .kam-alert { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 18px; }
    .kam-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; box-shadow: 0 2px 8px rgba(15,36,71,.04); margin-bottom: 20px; }
    .kam-card--gold { border: 2px solid #e5c158; }
    .kam-grid-form { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .kam-input { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 9px 12px; font-size: 13px; color: #0f2447; }
    .kam-btn { background: #0f2447; color: #fff; border: none; border-radius: 10px; padding: 9px 16px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .kam-btn--danger { background: #fee2e2; color: #b91c1c; }
    .kam-table-wrap { width: 100%; overflow-x: auto; }
    .kam-table { width: 100%; border-collapse: collapse; font-size: 13px; text-align: left; }
    .kam-table thead { background: #0f2447; color: #fff; }
    .kam-table th, .kam-table td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; }
    @media (max-width: 900px) { .kam-grid-form { grid-template-columns: 1fr; } }
</style>

<div class="kam-page">
    <div class="kam-head">
        <h1 class="kam-title">Pengaturan & Hak Akses Admin</h1>
        <p class="kam-sub">Kelola daftar akun admin pengelola Kos Aki Maman.</p>
    </div>

    @if(session('success'))
        <div class="kam-alert">{{ session('success') }}</div>
    @endif

    <div class="kam-card kam-card--gold">
        <h2 style="margin:0 0 12px;font-size:15px;font-weight:700;">+ Tambah Admin Baru</h2>
        <form method="POST" action="{{ route('admin.pengaturan.store') }}">
            @csrf
            <div class="kam-grid-form">
                <input type="text" name="nama" class="kam-input" placeholder="Nama lengkap" required>
                <input type="text" name="username" class="kam-input" placeholder="Username" required>
                <input type="email" name="email" class="kam-input" placeholder="Email" required>
                <input type="text" name="no_hp" class="kam-input" placeholder="No. HP (opsional)">
                <input type="password" name="password" class="kam-input" placeholder="Password (min. 6 karakter)" required>
                <button type="submit" class="kam-btn">Tambah Admin</button>
            </div>
        </form>
    </div>

    <div class="kam-card" style="padding:0;overflow:hidden;">
        <div class="kam-table-wrap">
            <table class="kam-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adminList as $admin)
                        <tr>
                            <td style="font-weight:600;">{{ $admin->nama }}</td>
                            <td>{{ $admin->username }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->no_hp ?? '-' }}</td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('admin.pengaturan.destroy', $admin->id_admin) }}" onsubmit="return confirm('Hapus akun admin ini?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="kam-btn kam-btn--danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:28px;color:#64748b;">Belum ada data admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

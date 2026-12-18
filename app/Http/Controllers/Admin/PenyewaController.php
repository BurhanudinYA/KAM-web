<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PenyewaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'semua');

        $summary = [
            'total' => 0,
            'aktif' => 0,
            'baru_bulan_ini' => 0,
            'tertunggak' => 0,
        ];

        $tenants = collect();
        $hasTable = false;
        $hasId = false;

        try {
            if (Schema::hasTable('penyewa')) {
                $hasTable = true;
                $hasId = Schema::hasColumn('penyewa', 'id');

                $query = DB::table('penyewa');
                $summary['total'] = (clone $query)->count();

                if (Schema::hasColumn('penyewa', 'status')) {
                    $summary['aktif'] = DB::table('penyewa')
                        ->whereIn('status', ['aktif', 'Aktif', 'active', 'Active'])
                        ->count();
                }

                if (Schema::hasColumn('penyewa', 'created_at')) {
                    $summary['baru_bulan_ini'] = DB::table('penyewa')
                        ->whereYear('created_at', now()->year)
                        ->whereMonth('created_at', now()->month)
                        ->count();
                }

                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        foreach (['nama', 'nama_lengkap', 'no_hp', 'telepon', 'email', 'nik'] as $col) {
                            if (Schema::hasColumn('penyewa', $col)) {
                                $q->orWhere($col, 'ilike', '%' . $search . '%');
                            }
                        }
                    });
                }

                if ($statusFilter !== 'semua' && Schema::hasColumn('penyewa', 'status')) {
                    $query->where('status', $statusFilter);
                }

                $orderCol = $hasId ? 'id' : (Schema::hasColumn('penyewa', 'created_at') ? 'created_at' : null);
                if ($orderCol) {
                    $query->orderByDesc($orderCol);
                }

                $tenants = $query->limit(50)->get();
            }

            if (Schema::hasTable('tagihan') && Schema::hasColumn('tagihan', 'status')) {
                $summary['tertunggak'] = DB::table('tagihan')
                    ->whereIn('status', ['terlambat', 'tertunggak', 'overdue', 'belum_bayar'])
                    ->count();
            }
        } catch (\Throwable) {
            // Fallback aman bila kolom di migrasi tim belum sesuai
        }

        return view('admin.penyewa', compact(
            'tenants',
            'summary',
            'search',
            'statusFilter',
            'hasTable',
            'hasId'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        if (! Schema::hasTable('penyewa')) {
            return back()->with('status', 'Tabel penyewa belum tersedia di database.');
        }

        $payload = [];
        $namaCol = Schema::hasColumn('penyewa', 'nama_lengkap') ? 'nama_lengkap' : (Schema::hasColumn('penyewa', 'nama') ? 'nama' : null);
        if ($namaCol) {
            $payload[$namaCol] = $validated['nama'];
        }

        foreach (['no_hp' => 'no_hp', 'email' => 'email', 'status' => 'status'] as $inputKey => $dbCol) {
            if (! empty($validated[$inputKey]) && Schema::hasColumn('penyewa', $dbCol)) {
                $payload[$dbCol] = $validated[$inputKey];
            }
        }

        if (Schema::hasColumn('penyewa', 'created_at')) {
            $payload['created_at'] = now();
        }
        if (Schema::hasColumn('penyewa', 'updated_at')) {
            $payload['updated_at'] = now();
        }

        try {
            DB::table('penyewa')->insert($payload);
            return redirect()->route('admin.penyewa')->with('status', 'Data penyewa berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('status', 'Gagal menyimpan penyewa: cek kolom wajib di skema database.');
        }
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        if (! Schema::hasTable('penyewa') || ! Schema::hasColumn('penyewa', 'id') || ! Schema::hasColumn('penyewa', 'status')) {
            return back()->with('status', 'Status penyewa belum dapat diperbarui pada skema saat ini.');
        }

        $updates = ['status' => $validated['status']];
        if (Schema::hasColumn('penyewa', 'updated_at')) {
            $updates['updated_at'] = now();
        }

        DB::table('penyewa')->where('id', $id)->update($updates);

        return redirect()->route('admin.penyewa')->with('status', 'Status penyewa diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if (! Schema::hasTable('penyewa') || ! Schema::hasColumn('penyewa', 'id')) {
            return back()->with('status', 'Data penyewa tidak dapat dihapus.');
        }

        DB::table('penyewa')->where('id', $id)->delete();

        return redirect()->route('admin.penyewa')->with('status', 'Data penyewa dihapus.');
    }
}

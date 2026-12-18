<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = strtolower((string) $request->query('status', 'semua'));

        $summary = [
            'total_masuk' => 0,
            'nominal_pending' => 0,
            'nominal_tertunggak' => 0,
            'lunas' => 0,
            'pending' => 0,
            'tertunggak' => 0,
            'ditolak' => 0,
        ];

        $payments = collect();
        $hasTable = false;
        $hasId = false;
        $tableName = null;

        try {
            $tableName = Schema::hasTable('pembayaran')
                ? 'pembayaran'
                : (Schema::hasTable('tagihan') ? 'tagihan' : null);

            if ($tableName !== null) {
                $hasTable = true;
                $hasId = Schema::hasColumn($tableName, 'id');

                $nominalCol = Schema::hasColumn($tableName, 'jumlah')
                    ? 'jumlah'
                    : (Schema::hasColumn($tableName, 'nominal') ? 'nominal' : (Schema::hasColumn($tableName, 'total') ? 'total' : null));

                if (Schema::hasColumn($tableName, 'status')) {
                    $rowsStatus = DB::table($tableName)
                        ->selectRaw('LOWER(status) as s, COUNT(*) as jml')
                        ->groupByRaw('LOWER(status)')
                        ->pluck('jml', 's');

                    $summary['lunas'] = (int) ($rowsStatus['lunas'] ?? $rowsStatus['terbayar'] ?? $rowsStatus['paid'] ?? $rowsStatus['dikonfirmasi'] ?? $rowsStatus['terverifikasi'] ?? 0);
                    $summary['pending'] = (int) ($rowsStatus['pending'] ?? $rowsStatus['menunggu'] ?? $rowsStatus['tertunda'] ?? 0);
                    $summary['ditolak'] = (int) ($rowsStatus['ditolak'] ?? $rowsStatus['gagal'] ?? $rowsStatus['batal'] ?? 0);
                    $summary['tertunggak'] = (int) (
                        ($rowsStatus['terlambat'] ?? 0)
                        + ($rowsStatus['overdue'] ?? 0)
                        + ($rowsStatus['tertunggak'] ?? 0)
                        + $summary['ditolak']
                    );

                    if ($nominalCol !== null) {
                        $summary['total_masuk'] = (float) DB::table($tableName)
                            ->whereIn(DB::raw('LOWER(status)'), ['lunas', 'terbayar', 'paid', 'dikonfirmasi', 'terverifikasi'])
                            ->sum($nominalCol);

                        $summary['nominal_pending'] = (float) DB::table($tableName)
                            ->whereIn(DB::raw('LOWER(status)'), ['pending', 'menunggu', 'tertunda'])
                            ->sum($nominalCol);

                        $summary['nominal_tertunggak'] = (float) DB::table($tableName)
                            ->whereIn(DB::raw('LOWER(status)'), ['terlambat', 'overdue', 'tertunggak', 'ditolak', 'gagal', 'batal'])
                            ->sum($nominalCol);
                    }
                } elseif ($nominalCol !== null) {
                    $summary['total_masuk'] = (float) DB::table($tableName)->sum($nominalCol);
                }

                $query = DB::table($tableName);

                if ($search !== '') {
                    $query->where(function ($q) use ($tableName, $search) {
                        foreach (['nama_penyewa', 'nama', 'nomor_kamar', 'kamar', 'kode_pembayaran', 'kode_tagihan', 'metode_pembayaran', 'metode'] as $col) {
                            if (Schema::hasColumn($tableName, $col)) {
                                $q->orWhere($col, 'ilike', '%' . $search . '%');
                            }
                        }
                    });
                }

                if ($statusFilter !== 'semua' && Schema::hasColumn($tableName, 'status')) {
                    if ($statusFilter === 'terlambat') {
                        $query->whereIn(DB::raw('LOWER(status)'), ['terlambat', 'overdue', 'tertunggak', 'ditolak', 'gagal', 'batal']);
                    } elseif ($statusFilter === 'lunas') {
                        $query->whereIn(DB::raw('LOWER(status)'), ['lunas', 'terbayar', 'paid', 'dikonfirmasi', 'terverifikasi']);
                    } else {
                        $query->whereRaw('LOWER(status) = ?', [$statusFilter]);
                    }
                }

                $orderCol = Schema::hasColumn($tableName, 'created_at')
                    ? 'created_at'
                    : ($hasId ? 'id' : null);

                if ($orderCol) {
                    $query->orderByDesc($orderCol);
                }

                $payments = $query->limit(100)->get();
            }
        } catch (\Throwable) {
            // Fallback aman bila nama kolom di skema tim berbeda
        }

        return view('admin.pembayaran', compact(
            'payments',
            'summary',
            'search',
            'statusFilter',
            'hasTable',
            'hasId',
            'tableName'
        ));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:lunas,pending,terlambat,ditolak'],
        ]);

        $tableName = Schema::hasTable('pembayaran')
            ? 'pembayaran'
            : (Schema::hasTable('tagihan') ? 'tagihan' : null);

        if ($tableName === null || ! Schema::hasColumn($tableName, 'id') || ! Schema::hasColumn($tableName, 'status')) {
            return back()->with('status', 'Status pembayaran belum dapat diperbarui pada skema saat ini.');
        }

        $updates = ['status' => $validated['status']];
        if (Schema::hasColumn($tableName, 'updated_at')) {
            $updates['updated_at'] = now();
        }

        DB::table($tableName)->where('id', $id)->update($updates);

        return redirect()->route('admin.pembayaran')->with('status', 'Status pembayaran diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $tableName = Schema::hasTable('pembayaran')
            ? 'pembayaran'
            : (Schema::hasTable('tagihan') ? 'tagihan' : null);

        if ($tableName === null || ! Schema::hasColumn($tableName, 'id')) {
            return back()->with('status', 'Data pembayaran tidak dapat dihapus.');
        }

        DB::table($tableName)->where('id', $id)->delete();

        return redirect()->route('admin.pembayaran')->with('status', 'Data pembayaran dihapus.');
    }
}

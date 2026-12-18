<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = strtolower((string) $request->query('status', 'semua'));

        $summary = [
            'total' => 0,
            'pending' => 0,
            'dikonfirmasi' => 0,
            'dibatalkan' => 0,
        ];

        $bookings = collect();
        $hasTable = false;
        $hasId = false;

        try {
            $tableName = Schema::hasTable('booking')
                ? 'booking'
                : (Schema::hasTable('bookings') ? 'bookings' : null);

            if ($tableName !== null) {
                $hasTable = true;
                $hasId = Schema::hasColumn($tableName, 'id');

                $summary['total'] = DB::table($tableName)->count();

                if (Schema::hasColumn($tableName, 'status')) {
                    $rowsStatus = DB::table($tableName)
                        ->selectRaw('LOWER(status) as s, COUNT(*) as jml')
                        ->groupByRaw('LOWER(status)')
                        ->pluck('jml', 's');

                    $summary['pending'] = (int) ($rowsStatus['pending'] ?? $rowsStatus['menunggu'] ?? 0);
                    $summary['dikonfirmasi'] = (int) ($rowsStatus['dikonfirmasi'] ?? $rowsStatus['confirmed'] ?? $rowsStatus['disetujui'] ?? 0);
                    $summary['dibatalkan'] = (int) ($rowsStatus['dibatalkan'] ?? $rowsStatus['cancelled'] ?? $rowsStatus['ditolak'] ?? 0);
                }

                $query = DB::table($tableName);

                if ($search !== '') {
                    $query->where(function ($q) use ($tableName, $search) {
                        foreach (['nama_pemesan', 'nama_penyewa', 'nama', 'nomor_kamar', 'kamar', 'kode_booking', 'no_hp', 'email'] as $col) {
                            if (Schema::hasColumn($tableName, $col)) {
                                $q->orWhere($col, 'ilike', '%' . $search . '%');
                            }
                        }
                    });
                }

                if ($statusFilter !== 'semua' && Schema::hasColumn($tableName, 'status')) {
                    $query->whereRaw('LOWER(status) = ?', [$statusFilter]);
                }

                $orderCol = Schema::hasColumn($tableName, 'created_at')
                    ? 'created_at'
                    : ($hasId ? 'id' : null);

                if ($orderCol) {
                    $query->orderByDesc($orderCol);
                }

                $bookings = $query->limit(100)->get();
            }
        } catch (\Throwable) {
            // Fallback aman bila nama kolom di skema tim berbeda
        }

        return view('admin.booking', compact(
            'bookings',
            'summary',
            'search',
            'statusFilter',
            'hasTable',
            'hasId'
        ));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,dikonfirmasi,dibatalkan'],
        ]);

        $tableName = Schema::hasTable('booking')
            ? 'booking'
            : (Schema::hasTable('bookings') ? 'bookings' : null);

        if ($tableName === null || ! Schema::hasColumn($tableName, 'id') || ! Schema::hasColumn($tableName, 'status')) {
            return back()->with('status', 'Status booking belum dapat diperbarui pada skema saat ini.');
        }

        $updates = ['status' => $validated['status']];
        if (Schema::hasColumn($tableName, 'updated_at')) {
            $updates['updated_at'] = now();
        }

        DB::table($tableName)->where('id', $id)->update($updates);

        return redirect()->route('admin.booking')->with('status', 'Status booking diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $tableName = Schema::hasTable('booking')
            ? 'booking'
            : (Schema::hasTable('bookings') ? 'bookings' : null);

        if ($tableName === null || ! Schema::hasColumn($tableName, 'id')) {
            return back()->with('status', 'Data booking tidak dapat dihapus.');
        }

        DB::table($tableName)->where('id', $id)->delete();

        return redirect()->route('admin.booking')->with('status', 'Data booking dihapus.');
    }
}

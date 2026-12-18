<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class KamarController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = strtolower((string) $request->query('status', 'semua'));

        $summary = [
            'total' => 0,
            'tersedia' => 0,
            'terisi' => 0,
            'pemeliharaan' => 0,
        ];

        $rooms = collect();
        $hasTable = false;
        $hasId = false;

        try {
            if (Schema::hasTable('kamar')) {
                $hasTable = true;
                $hasId = Schema::hasColumn('kamar', 'id');

                $summary['total'] = DB::table('kamar')->count();

                if (Schema::hasColumn('kamar', 'status')) {
                    $rowsStatus = DB::table('kamar')
                        ->selectRaw('LOWER(status) as s, COUNT(*) as jml')
                        ->groupByRaw('LOWER(status)')
                        ->pluck('jml', 's');

                    $summary['tersedia'] = (int) ($rowsStatus['tersedia'] ?? $rowsStatus['kosong'] ?? $rowsStatus['available'] ?? 0);
                    $summary['terisi'] = (int) ($rowsStatus['terisi'] ?? $rowsStatus['ditempati'] ?? $rowsStatus['occupied'] ?? 0);
                    $summary['pemeliharaan'] = (int) ($rowsStatus['pemeliharaan'] ?? $rowsStatus['perbaikan'] ?? $rowsStatus['maintenance'] ?? 0);
                }

                $query = DB::table('kamar');

                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        foreach (['nomor_kamar', 'nama_kamar', 'kode_kamar', 'tipe', 'tipe_kamar', 'fasilitas'] as $col) {
                            if (Schema::hasColumn('kamar', $col)) {
                                $q->orWhere($col, 'ilike', '%' . $search . '%');
                            }
                        }
                    });
                }

                if ($statusFilter !== 'semua' && Schema::hasColumn('kamar', 'status')) {
                    $query->whereRaw('LOWER(status) = ?', [$statusFilter]);
                }

                $orderCol = Schema::hasColumn('kamar', 'nomor_kamar')
                    ? 'nomor_kamar'
                    : ($hasId ? 'id' : null);

                if ($orderCol) {
                    $query->orderBy($orderCol);
                }

                $rooms = $query->limit(100)->get();
            }
        } catch (\Throwable) {
            // Fallback aman bila nama kolom di skema tim berbeda
        }

        return view('admin.kamar', compact(
            'rooms',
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
            'nomor_kamar' => ['required', 'string', 'max:30'],
            'tipe' => ['nullable', 'string', 'max:60'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'fasilitas' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:tersedia,terisi,pemeliharaan'],
        ]);

        if (! Schema::hasTable('kamar')) {
            return back()->with('status', 'Tabel kamar belum tersedia di database.');
        }

        $payload = [];

        $noCol = Schema::hasColumn('kamar', 'nomor_kamar')
            ? 'nomor_kamar'
            : (Schema::hasColumn('kamar', 'nama_kamar') ? 'nama_kamar' : null);
        if ($noCol) {
            $payload[$noCol] = $validated['nomor_kamar'];
        }

        $tipeCol = Schema::hasColumn('kamar', 'tipe_kamar')
            ? 'tipe_kamar'
            : (Schema::hasColumn('kamar', 'tipe') ? 'tipe' : null);
        if ($tipeCol && ! empty($validated['tipe'])) {
            $payload[$tipeCol] = $validated['tipe'];
        }

        $hargaCol = Schema::hasColumn('kamar', 'harga_bulanan')
            ? 'harga_bulanan'
            : (Schema::hasColumn('kamar', 'harga') ? 'harga' : null);
        if ($hargaCol && isset($validated['harga']) && $validated['harga'] !== '') {
            $payload[$hargaCol] = $validated['harga'];
        }

        if (! empty($validated['fasilitas']) && Schema::hasColumn('kamar', 'fasilitas')) {
            $payload['fasilitas'] = $validated['fasilitas'];
        }

        if (Schema::hasColumn('kamar', 'status')) {
            $payload['status'] = $validated['status'];
        }

        if (Schema::hasColumn('kamar', 'created_at')) {
            $payload['created_at'] = now();
        }
        if (Schema::hasColumn('kamar', 'updated_at')) {
            $payload['updated_at'] = now();
        }

        try {
            DB::table('kamar')->insert($payload);
            return redirect()->route('admin.kamar')->with('status', 'Data kamar berhasil ditambahkan.');
        } catch (\Throwable) {
            return back()->withInput()->with('status', 'Gagal menyimpan kamar: cek kolom wajib di skema database.');
        }
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:tersedia,terisi,pemeliharaan'],
        ]);

        if (! Schema::hasTable('kamar') || ! Schema::hasColumn('kamar', 'id') || ! Schema::hasColumn('kamar', 'status')) {
            return back()->with('status', 'Status kamar belum dapat diperbarui pada skema saat ini.');
        }

        $updates = ['status' => $validated['status']];
        if (Schema::hasColumn('kamar', 'updated_at')) {
            $updates['updated_at'] = now();
        }

        DB::table('kamar')->where('id', $id)->update($updates);

        return redirect()->route('admin.kamar')->with('status', 'Status kamar diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if (! Schema::hasTable('kamar') || ! Schema::hasColumn('kamar', 'id')) {
            return back()->with('status', 'Data kamar tidak dapat dihapus.');
        }

        DB::table('kamar')->where('id', $id)->delete();

        return redirect()->route('admin.kamar')->with('status', 'Data kamar dihapus.');
    }
}

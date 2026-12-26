<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate, $periodeMode, $periodeLabel] = $this->resolvePeriod($request);

        $data = array_merge(
            Laporan::getLaporanPemasukan($startDate, $endDate),
            Laporan::getLaporanPembayaran($startDate, $endDate),
            Laporan::getLaporanKamar(),
            [
                'periodeMode'  => $periodeMode,
                'periodeLabel' => $periodeLabel,
                'startDate'    => $startDate->toDateString(),
                'endDate'      => $endDate->toDateString(),
            ]
        );

        return view('admin.laporan', $data);
    }

    public function print(Request $request)
    {
        [$startDate, $endDate, $periodeMode, $periodeLabel] = $this->resolvePeriod($request);

        $data = array_merge(
            Laporan::exportLaporan($startDate, $endDate),
            [
                'periodeMode'  => $periodeMode,
                'periodeLabel' => $periodeLabel,
                'startDate'    => $startDate->toDateString(),
                'endDate'      => $endDate->toDateString(),
            ]
        );

        return view('admin.laporan-print', $data);
    }

    private function resolvePeriod(Request $request): array
    {
        $mode = $request->query('periode', '6_bulan');
        $today = Carbon::today();

        if ($mode === 'custom' && $request->filled('dari') && $request->filled('sampai')) {
            $start = Carbon::parse($request->query('dari'))->startOfDay();
            $end = Carbon::parse($request->query('sampai'))->endOfDay();
            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }

            return [$start, $end, 'custom', $start->format('d M Y') . ' – ' . $end->format('d M Y')];
        }

        if ($mode === '12_bulan') {
            $start = $today->copy()->subMonthsNoOverflow(11)->startOfMonth();

            return [$start, $today->copy()->endOfDay(), '12_bulan', '12 Bulan Terakhir'];
        }

        $start = $today->copy()->subMonthsNoOverflow(5)->startOfMonth();

        return [$start, $today->copy()->endOfDay(), '6_bulan', '6 Bulan Terakhir'];
    }
}

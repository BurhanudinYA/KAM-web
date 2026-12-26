<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);

        return view('admin.laporan', $data);
    }

    public function print(Request $request)
    {
        $data = $this->buildReportData($request);

        return view('admin.laporan-print', $data);
    }

    private function buildReportData(Request $request): array
    {
        [$startDate, $endDate, $periodeMode, $periodeLabel] = $this->resolvePeriod($request);

        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        // Tagihan unik yang memiliki pembayaran 'valid' dalam rentang tanggal (anti hitung ganda)
        $validTagihanSub = DB::table('pembayaran as p')
            ->select(
                'p.id_tagihan',
                DB::raw('MAX(p.tanggal_bayar) as tanggal_valid_terakhir')
            )
            ->where('p.status', 'valid')
            ->whereBetween(DB::raw('CAST(p.tanggal_bayar AS date)'), [$startStr, $endStr])
            ->groupBy('p.id_tagihan');

        $totalPemasukan = (int) DB::table('tagihan as t')
            ->joinSub($validTagihanSub, 'vt', function ($join) {
                $join->on('t.id_tagihan', '=', 'vt.id_tagihan');
            })
            ->selectRaw('COALESCE(SUM(t.nominal), 0) as total')
            ->value('total');

        // Grafik pemasukan per bulan (PostgreSQL TO_CHAR)
        $monthlyRows = DB::table('tagihan as t')
            ->joinSub($validTagihanSub, 'vt', function ($join) {
                $join->on('t.id_tagihan', '=', 'vt.id_tagihan');
            })
            ->selectRaw("TO_CHAR(CAST(vt.tanggal_valid_terakhir AS date), 'YYYY-MM') as bulan")
            ->selectRaw('COALESCE(SUM(t.nominal), 0) as total')
            ->groupBy(DB::raw("TO_CHAR(CAST(vt.tanggal_valid_terakhir AS date), 'YYYY-MM')"))
            ->pluck('total', 'bulan');

        $chartLabels = [];
        $chartValues = [];
        $period = CarbonPeriod::create(
            $startDate->copy()->startOfMonth(),
            '1 month',
            $endDate->copy()->startOfMonth()
        );
        foreach ($period as $month) {
            $key = $month->format('Y-m');
            $chartLabels[] = $month->translatedFormat('M Y');
            $chartValues[] = (int) ($monthlyRows[$key] ?? 0);
        }

        // Statistik pembayaran
        $pembayaranCounts = DB::table('pembayaran')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $tagihanCounts = DB::table('tagihan')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statistikPembayaran = [
            'valid'              => (int) ($pembayaranCounts['valid'] ?? 0),
            'menunggu_verifikasi'=> (int) ($pembayaranCounts['menunggu_verifikasi'] ?? 0),
            'ditolak'            => (int) ($pembayaranCounts['ditolak'] ?? 0),
            'belum_bayar'        => (int) ($tagihanCounts['belum_bayar'] ?? 0),
            'terlambat'          => (int) ($tagihanCounts['terlambat'] ?? 0),
        ];

        // Statistik penghuni aktif (unik per penyewa)
        $penghuniAktif = (int) DB::table('penyewaan')
            ->where('status', 'aktif')
            ->distinct()
            ->count('id_penyewa');

        // Statistik kamar
        $kamarCounts = DB::table('kamar')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statistikKamar = [
            'terisi'    => (int) ($kamarCounts['terisi'] ?? 0),
            'tersedia'  => (int) ($kamarCounts['tersedia'] ?? 0),
            'perbaikan' => (int) ($kamarCounts['perbaikan'] ?? 0),
        ];

        // Tabel pembayaran terbaru (nominal dari tagihan.nominal)
        $pembayaranTerbaru = DB::table('pembayaran as p')
            ->leftJoin('penyewa as py', 'p.id_penyewa', '=', 'py.id_penyewa')
            ->leftJoin('tagihan as t', 'p.id_tagihan', '=', 't.id_tagihan')
            ->leftJoin('penyewaan as pw', 't.id_penyewaan', '=', 'pw.id_penyewaan')
            ->leftJoin('kamar as k', 'pw.id_kamar', '=', 'k.id_kamar')
            ->whereBetween(DB::raw('CAST(p.tanggal_bayar AS date)'), [$startStr, $endStr])
            ->select([
                'p.id_pembayaran',
                'py.nama as nama_penyewa',
                'k.nomor_kamar',
                DB::raw('COALESCE(t.nominal, 0) as nominal'),
                'p.tanggal_bayar',
                'p.status',
            ])
            ->orderByDesc('p.tanggal_bayar')
            ->orderByDesc('p.id_pembayaran')
            ->limit(10)
            ->get();

        return [
            'periodeMode'         => $periodeMode,
            'periodeLabel'        => $periodeLabel,
            'startDate'           => $startStr,
            'endDate'             => $endStr,
            'totalPemasukan'      => $totalPemasukan,
            'chartLabels'         => $chartLabels,
            'chartValues'         => $chartValues,
            'hasChartData'        => array_sum($chartValues) > 0,
            'statistikPembayaran' => $statistikPembayaran,
            'penghuniAktif'       => $penghuniAktif,
            'statistikKamar'      => $statistikKamar,
            'pembayaranTerbaru'   => $pembayaranTerbaru,
        ];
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

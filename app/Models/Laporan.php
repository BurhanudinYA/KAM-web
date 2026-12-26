<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    public $timestamps = false;

    protected $fillable = [
        'total_pemasukan',
        'periode',
        'id_admin',
    ];

    public static function getLaporanPemasukan(Carbon $startDate, Carbon $endDate): array
    {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $validTagihanSub = DB::table('pembayaran as p')
            ->select(
                'p.id_tagihan',
                DB::raw('MAX(p.tanggal_bayar) as tanggal_valid_terakhir')
            )
            ->where('p.status', 'valid')
            ->whereBetween(DB::raw('CAST(p.tanggal_bayar AS date)'), [$startStr, $endStr])
            ->groupBy('p.id_tagihan');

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

        $totalPemasukan = array_sum($chartValues);

        return [
            'totalPemasukan' => $totalPemasukan,
            'chartLabels'    => $chartLabels,
            'chartValues'    => $chartValues,
            'hasChartData'   => $totalPemasukan > 0,
        ];
    }

    public static function getLaporanPembayaran(Carbon $startDate, Carbon $endDate, int $limit = 10): array
    {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $pembayaranCounts = DB::table('pembayaran')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $tagihanCounts = DB::table('tagihan')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statistikPembayaran = [
            'valid'               => (int) ($pembayaranCounts['valid'] ?? 0),
            'menunggu_verifikasi' => (int) ($pembayaranCounts['menunggu_verifikasi'] ?? 0),
            'ditolak'             => (int) ($pembayaranCounts['ditolak'] ?? 0),
            'belum_bayar'         => (int) ($tagihanCounts['belum_bayar'] ?? 0),
            'terlambat'           => (int) ($tagihanCounts['terlambat'] ?? 0),
        ];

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
            ->limit($limit)
            ->get();

        return [
            'statistikPembayaran' => $statistikPembayaran,
            'pembayaranTerbaru'   => $pembayaranTerbaru,
        ];
    }

    public static function getLaporanKamar(): array
    {
        $penghuniAktif = (int) DB::table('penyewaan')
            ->where('status', 'aktif')
            ->distinct()
            ->count('id_penyewa');

        $kamarCounts = DB::table('kamar')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statistikKamar = [
            'terisi'    => (int) ($kamarCounts['terisi'] ?? 0),
            'tersedia'  => (int) ($kamarCounts['tersedia'] ?? 0),
            'perbaikan' => (int) ($kamarCounts['perbaikan'] ?? 0),
        ];

        return [
            'penghuniAktif'  => $penghuniAktif,
            'statistikKamar' => $statistikKamar,
        ];
    }

    public static function exportLaporan(Carbon $startDate, Carbon $endDate): array
    {
        return array_merge(
            self::getLaporanPemasukan($startDate, $endDate),
            self::getLaporanPembayaran($startDate, $endDate, 50),
            self::getLaporanKamar()
        );
    }
}

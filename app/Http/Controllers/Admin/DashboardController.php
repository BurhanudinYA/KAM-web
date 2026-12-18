<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'pendapatan_bulan_ini' => 0,
            'total_kamar' => 0,
            'kamar_terisi' => 0,
            'booking_pending' => 0,
            'pembayaran_pending' => 0,
            'okupansi' => 0,
        ];

        $recentPayments = collect();

        try {
            if (Schema::hasTable('kamar')) {
                $stats['total_kamar'] = DB::table('kamar')->count();
                if (Schema::hasColumn('kamar', 'status')) {
                    $stats['kamar_terisi'] = DB::table('kamar')
                        ->whereIn('status', ['terisi', 'Terisi', 'occupied', 'Occupied'])
                        ->count();
                }
                $stats['okupansi'] = $stats['total_kamar'] > 0
                    ? (int) round(($stats['kamar_terisi'] / $stats['total_kamar']) * 100)
                    : 0;
            }

            if (Schema::hasTable('booking') && Schema::hasColumn('booking', 'status')) {
                $stats['booking_pending'] = DB::table('booking')
                    ->whereIn('status', ['pending', 'menunggu', 'Menunggu Verifikasi'])
                    ->count();
            }

            if (Schema::hasTable('pembayaran')) {
                if (Schema::hasColumn('pembayaran', 'status')) {
                    $stats['pembayaran_pending'] = DB::table('pembayaran')
                        ->whereIn('status', ['pending', 'menunggu', 'Menunggu Verifikasi'])
                        ->count();
                }

                if (Schema::hasColumn('pembayaran', 'nominal') || Schema::hasColumn('pembayaran', 'jumlah')) {
                    $col = Schema::hasColumn('pembayaran', 'nominal') ? 'nominal' : 'jumlah';
                    $q = DB::table('pembayaran');
                    if (Schema::hasColumn('pembayaran', 'status')) {
                        $q->whereIn('status', ['lunas', 'terbayar', 'Terbayar', 'diterima', 'Diterima']);
                    }
                    $stats['pendapatan_bulan_ini'] = (int) $q->sum($col);
                }

                $recentPayments = DB::table('pembayaran')->latest('id')->limit(5)->get();
            }
        } catch (\Throwable) {
            // Fallback diam-diam saat skema kolom belum sinkron di environment lokal
        }

        return view('admin.dashboard', compact('stats', 'recentPayments'));
    }
}

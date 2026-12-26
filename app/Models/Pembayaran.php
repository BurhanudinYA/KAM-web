<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;

    protected $fillable = [
        'status',
        'metode_bayar',
        'tanggal_bayar',
        'bukti_bayar',
        'id_tagihan',
        'id_penyewa',
    ];

    public static function verifikasiTransaksi(int $idPembayaran, string $status): bool
    {
        return (bool) DB::table('pembayaran')
            ->where('id_pembayaran', $idPembayaran)
            ->update(['status' => $status]);
    }

    public static function tambahPencatatan(array $data): self
    {
        return self::create($data);
    }

    public static function editPencatatan(int $idPembayaran, array $data): bool
    {
        return (bool) DB::table('pembayaran')
            ->where('id_pembayaran', $idPembayaran)
            ->update($data);
    }

    public static function hapusPencatatan(int $idPembayaran): bool
    {
        return (bool) DB::table('pembayaran')
            ->where('id_pembayaran', $idPembayaran)
            ->delete();
    }

    public static function getRiwayatPenyewa(int $idPenyewa)
    {
        return DB::table('pembayaran as p')
            ->leftJoin('tagihan as t', 'p.id_tagihan', '=', 't.id_tagihan')
            ->where('p.id_penyewa', $idPenyewa)
            ->select([
                'p.id_pembayaran',
                'p.tanggal_bayar',
                'p.metode_bayar',
                'p.status',
                DB::raw('COALESCE(t.nominal, 0) as nominal'),
            ])
            ->orderByDesc('p.tanggal_bayar')
            ->get();
    }
}

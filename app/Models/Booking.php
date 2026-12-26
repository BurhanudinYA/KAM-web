<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    protected $table = 'booking';
    protected $primaryKey = 'id_booking';
    public $timestamps = false;

    protected $fillable = [
        'tanggal_booking',
        'tanggal_sewa',
        'status',
        'id_kamar',
        'id_calon_penyewa',
    ];

    public static function cekKetersediaan(int $idKamar): bool
    {
        return DB::table('kamar')
            ->where('id_kamar', $idKamar)
            ->where('status', 'tersedia')
            ->exists();
    }

    public static function updateVerifikasi(int $idBooking, string $status): bool
    {
        return (bool) DB::table('booking')
            ->where('id_booking', $idBooking)
            ->update(['status' => $status]);
    }

    public static function tambahBooking(array $data): self
    {
        return self::create($data);
    }

    public static function editBooking(int $idBooking, array $data): bool
    {
        return (bool) DB::table('booking')
            ->where('id_booking', $idBooking)
            ->update($data);
    }

    public static function hapusBooking(int $idBooking): bool
    {
        return (bool) DB::table('booking')
            ->where('id_booking', $idBooking)
            ->delete();
    }
}

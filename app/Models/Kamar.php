<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    public $timestamps = false;

    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'deskripsi',
        'status',
        'harga',
        'foto',
    ];

    public static function cariKamar(string $keyword)
    {
        return self::where('nomor_kamar', 'ilike', "%{$keyword}%")
            ->orWhere('tipe_kamar', 'ilike', "%{$keyword}%")
            ->orderBy('nomor_kamar')
            ->get();
    }

    public static function cekStatusKamar(int $idKamar): ?string
    {
        return self::where('id_kamar', $idKamar)->value('status');
    }

    public static function getDetailKamar(int $idKamar)
    {
        return self::find($idKamar);
    }

    public static function getFotoKamar(int $idKamar): ?string
    {
        return self::where('id_kamar', $idKamar)->value('foto');
    }

    public static function tambahKamar(array $data): self
    {
        return self::create($data);
    }

    public static function updateKamar(int $idKamar, array $data): bool
    {
        return (bool) DB::table('kamar')
            ->where('id_kamar', $idKamar)
            ->update($data);
    }

    public static function hapusKamar(int $idKamar): bool
    {
        return (bool) DB::table('kamar')
            ->where('id_kamar', $idKamar)
            ->delete();
    }

    public static function updateStatus(int $idKamar, string $status): bool
    {
        return (bool) DB::table('kamar')
            ->where('id_kamar', $idKamar)
            ->update(['status' => $status]);
    }
}

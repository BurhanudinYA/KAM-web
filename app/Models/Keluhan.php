<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Keluhan extends Model
{
    protected $table = 'keluhan';
    protected $primaryKey = 'id_keluhan';
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori',
        'tanggapan',
        'status',
        'id_penyewa',
    ];
    public static function getAllKeluhan(?string $status = null)
    {
        $query = DB::table('keluhan as k')
            ->leftJoin('penyewa as p', 'k.id_penyewa', '=', 'p.id_penyewa')
            ->select([
                'k.id_keluhan',
                'k.judul',
                'k.deskripsi',
                'k.kategori',
                'k.tanggapan',
                'k.status',
                'k.id_penyewa',
                'p.nama as nama_penyewa',
            ])
            ->orderByDesc('k.id_keluhan');

        if ($status && $status !== 'semua') {
            $query->where('k.status', $status);
        }

        return $query->get();
    }
    public static function tanggapiKeluhan(int $idKeluhan, string $tanggapan, string $status): bool
    {
        return (bool) DB::table('keluhan')
            ->where('id_keluhan', $idKeluhan)
            ->update([
                'tanggapan' => $tanggapan,
                'status'    => $status,
            ]);
    }
}

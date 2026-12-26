<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Aturan extends Model
{
    protected $table = 'aturan';
    protected $primaryKey = 'id_aturan';
    public $timestamps = false;

    protected $fillable = [
        'isi_aturan',
    ];
    public static function getAturan()
    {
        return DB::table('aturan')
            ->select(['id_aturan', 'isi_aturan'])
            ->orderBy('id_aturan')
            ->get();
    }
    public static function updateAturan(int $idAturan, string $isiAturan): bool
    {
        return (bool) DB::table('aturan')
            ->where('id_aturan', $idAturan)
            ->update(['isi_aturan' => $isiAturan]);
    }
}

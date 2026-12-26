<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'username',
        'email',
        'no_hp',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public static function tambahUser(array $data): self
    {
        $data['password'] = Hash::make($data['password']);

        return self::create($data);
    }

    public static function updateAkses(int $idAdmin, array$data): bool
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return (bool) DB::table('admin')
            ->where('id_admin', $idAdmin)
            ->update($data);
    }

    public static function hapusUser(int $idAdmin): bool
    {
        return (bool) DB::table('admin')
            ->where('id_admin', $idAdmin)
            ->delete();
    }

    public static function getPenghuniAktif()
    {
        return DB::table('penyewaan as pw')
            ->join('penyewa as py', 'pw.id_penyewa', '=', 'py.id_penyewa')
            ->where('pw.status', 'aktif')
            ->select('py.id_penyewa', 'py.nama', 'py.email', 'py.no_hp')
            ->distinct()
            ->get();
    }
}

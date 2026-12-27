<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'idKamar';

    protected $fillable = [
        'nomorKamar',
        'tipe',
        'harga',
        'status',
        'deskripsi',
        'foto',
    ];
}

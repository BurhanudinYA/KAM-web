<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonPenyewa extends Model
{
    protected $table = 'calon_penyewa';
    protected $primaryKey = 'id_calon_penyewa';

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
}
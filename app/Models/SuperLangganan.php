<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuperLangganan extends Model
{
    protected $table = "SuperLangganan";

    protected $fillable = ([
        'nama',
        'tarif_bulan',
        'tarif_tahun',
        'disbul',
        'distah',
        'max_unit',
        'max_cabang',
        'deskripsi',
        'populer',
        'status',
    ]);
}

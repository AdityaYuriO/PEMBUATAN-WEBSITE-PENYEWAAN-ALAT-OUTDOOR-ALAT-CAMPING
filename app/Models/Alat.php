<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'stok_tersedia',
        'stok_total',
        'harga_sewa',
        'status_kondisi',
        'deskripsi',
        'foto',
    ];
}
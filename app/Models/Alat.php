<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'kode_alat',
        'kode_sku',
        'nama_alat',
        'kategori',
        'merek',
        'nama_mitra',
        'lokasi_rak',
        'stok_total',
        'stok_tersedia',
        'batas_stok_menipis',
        'harga_sewa',
        'kelengkapan',
        'spesifikasi',
        'foto_alat',
        'status_kondisi',
        'status_tayang',
    ];

    protected $casts = [
        'kelengkapan' => 'array',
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
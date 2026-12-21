<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kategori extends Model
{
    use SoftDeletes;

    protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
        'ikon',
        'warna',
        'gambar',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'urutan'    => 'integer',
        'is_active' => 'boolean',
    ];

    // Aktifkan / sesuaikan dengan nama Model alat kamu nanti (misal: Alat::class atau Produk::class)
    public function produk()
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }
}

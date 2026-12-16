<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;

class kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ([
        'nama_kategori',
        'deskripsi',
    ]);

    public function produk() {
        return $this->hasMany(Produk::class);
    }
}

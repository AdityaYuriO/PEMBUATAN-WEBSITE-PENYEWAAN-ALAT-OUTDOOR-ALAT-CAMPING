<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Rental;
use App\Models\kategori;
use App\Models\detailItem;
use App\Models\produkDiskusi;
use App\Models\Keranjang;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = ([
        'rental_id',
        'kategori_id',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'jeda',
        'paket',
        'status',
        'foto',
    ]);

    public function rental() {
        return $this->belongsTo(Rental::class);
    }

    public function kategori() {
        return $this->belongsTo(Kategori::class);
    }

    public function detailItem() {
        return $this->hasOne(detailItem::class);
    }

    public function produkDiskusi() {
        return $this->hasMany(produkDiskusi::class);
    }

    public function keranjang() {
        return $this->hasOne(Keranjang::class);
    }
}

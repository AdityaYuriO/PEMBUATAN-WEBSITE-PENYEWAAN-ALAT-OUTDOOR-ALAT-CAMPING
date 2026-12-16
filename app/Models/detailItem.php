<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;
use App\Models\Transaksi;

class detailItem extends Model
{
    protected $table = 'detail_item';

    protected $fillable = ([
        'produk_id',
        'transaksi_id',
        'jumlah',
        'hari',
        'total_harga'
    ]);

    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }

    public function produk() {
        return $this->belongsTo(Produk::class);
    }
}

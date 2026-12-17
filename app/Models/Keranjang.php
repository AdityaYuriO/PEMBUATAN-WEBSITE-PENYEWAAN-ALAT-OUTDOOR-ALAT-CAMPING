<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\models\customer;
use App\Models\Produk;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $fillable = ([
        'customer_id',
        'produk_id',
        'jumlah',
    ]);

    public function produk() {
        return $this->belongsTo(Produk::class);
    }

    public function customer() {
        return $this->belongsTo(customer::class);
    }
}

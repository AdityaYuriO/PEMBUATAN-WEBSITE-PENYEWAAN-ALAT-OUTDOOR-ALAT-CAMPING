<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\Produk;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = ([
        'transaksi_id',
        'customer_id',
        'rental_id',
        'produk_id',
        'rating',
        'komen',
        'balasan_owner',
    ]);

    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }

    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function rental() {
        return $this->belongsTo(Rental::class);
    }

    public function produk() {
        return $this->belongsTo(Produk::class);
    }
}

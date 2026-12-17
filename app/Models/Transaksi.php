<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\Voucher;
use App\Models\Ulasan;
use App\Models\Komplain;
use App\Models\denda;
use App\Models\detailItem;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = ([
        'customer_id',
        'rental_id',
        'voucher_id',
        'kode_booking',
        'mulai',
        'berakhir',
        'total_hari',
        'total_harga',
        'total_diskon',
        'layanan',
        'komisi',
        'total_komisi',
        'total_bayar',
        'owner_pemasukan',
        'status',
        'qr_pengambilan',
        'waktu_pengambilan',
        'poto_pengambilan',
        'poto_pengembalian',
        'waktu_pengembalian',
    ]);

    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function rental() {
        return $this->belongsTo(Rental::class);
    }

    public function voucher() {
        return $this->belongsTo(Voucher::class);
    }

    public function ulasan() {
        return $this->hasMany(Ulasan::class);
    }

    public function komplain() {
        return $this->hasMany(komplain::class);
    }

    public function denda() {
        return $this->hasOne(denda::class);
    }

    public function detailItem() {
        return $this->hasOne(detailItem::class);
    }
}

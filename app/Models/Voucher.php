<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table = 'voucher';

    protected $fillable = ([
        'rental_id',
        'kode',
        'tipe_diskon',
        'nilai_diskon',
        'min_transaksi',
        'quota',
        'digunakan',
        'mulai',
        'berakhir',
        'status',
    ]);
}

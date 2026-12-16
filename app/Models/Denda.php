<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Denda extends Model
{
    protected $table = 'denda';

    protected $fillable = ([
        'transaksi_id',
        'tipe',
        'harga',
        'deskripsi',
        'foto',
        'status',
    ]);

    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }
}

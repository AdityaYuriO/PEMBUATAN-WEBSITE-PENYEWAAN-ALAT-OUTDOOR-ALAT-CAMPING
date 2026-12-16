<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ownerLangganan;

class PaketLangganan extends Model
{
    protected $table = 'paket_langganan';

    protected $fillable = ([
        'name',
        'harga_bulanan',
        'max_produk',
        'komisi',
        'slot_iklan',
        'lencana',
        'fitur',
    ]);

    public function ownerLagganan() {
        return $this->hasMany(ownerLangganan::class);
    }
}

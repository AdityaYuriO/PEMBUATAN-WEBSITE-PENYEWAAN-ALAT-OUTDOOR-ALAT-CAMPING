<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLangganan extends Model
{
    protected $table = 'paket_langganan';

    protected $fillable = [
        'name',
        'harga_bulanan',
        'max_produk',
        'komisi',
        'slot_iklan',
        'lencana',
        'fitur',
    ];

    protected $casts = [
        'harga_bulanan' => 'decimal:2',
        'komisi'        => 'decimal:2',
        'fitur'         => 'array',
    ];

    public function ownerLangganan(): HasMany
    {
        return $this->hasMany(ownerLangganan::class, 'paket_langganan_id');
    }
}

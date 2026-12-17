<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PaketLangganan;
use App\Models\Owner;
use App\Models\Rental;

class ownerLangganan extends Model
{
    protected $table = 'owner_langganan';

    protected $fillable = ([
        'rental_id',
        'owner_id',
        'paket_langganan_id',
        'mulai',
        'berakhir',
        'status',
    ]);

    public function paketLangganan() {
        return $this->belongsTo(PaketLangganan::class);
    }

    public function owner() {
        return $this->belongsTo(Owner::class);
    }

    public function rental() {
        return $this->belongsTo(Rental::class);
    }
}

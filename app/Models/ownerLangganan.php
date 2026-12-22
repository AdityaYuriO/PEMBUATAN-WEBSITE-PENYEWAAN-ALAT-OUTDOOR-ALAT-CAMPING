<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class OwnerLangganan extends Model
{
    protected $table = 'owner_langganan';

    protected $fillable = [
        'rental_id',
        'owner_id',
        'paket_langganan_id',
        'mulai',
        'berakhir',
        'status',
    ];

    protected $casts = [
        'mulai'    => 'datetime',
        'berakhir' => 'datetime',
    ];

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketLangganan::class, 'paket_langganan_id');
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }

    public function owner(): BelongsTo
    {
        // Ganti ke User::class jika owner_id merujuk ke tabel users
        return $this->belongsTo(Owner::class, 'owner_id');
    }

    public function payments(): MorphMany
    {
        return $this->morphMany(Payments::class, 'payable');
    }

    public function latestPayment(): MorphOne
    {
        return $this->morphOne(Payments::class, 'payable')->latestOfMany();
    }
}

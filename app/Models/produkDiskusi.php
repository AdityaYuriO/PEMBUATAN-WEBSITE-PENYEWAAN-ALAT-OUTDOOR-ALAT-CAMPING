<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class produkDiskusi extends Model
{
    protected $table = 'diskusi_produk';

    protected $fillable = ([
        'user_id',
        'produk_id',
        'induk_id',
        'pesan'
    ]);

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function produk() {
        return $this->belongsTo(Produk::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;
use App\Models\User;

class Komplain extends Model
{
    protected $table = 'komplain';

    protected $fillable = ([
        'transaksi_id',
        'user_id',
        'alasan',
        'foto',
        'status',
        'pengembalian_dana',
        'sisa_dana_owner',
        'catatan',
        'selesai',
    ]);

    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}

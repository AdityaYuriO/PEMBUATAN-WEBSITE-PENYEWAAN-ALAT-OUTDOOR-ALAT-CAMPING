<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Komplain;

class fotoKomplain extends Model
{
    protected $table = 'foto_komplain';

    protected $fillable = ([
        'komplain_id',
        'nama_file',
        'path_file',
    ]);

    public function komplain() {
        return $this->belongsTo(Komplain::class);
    }
}

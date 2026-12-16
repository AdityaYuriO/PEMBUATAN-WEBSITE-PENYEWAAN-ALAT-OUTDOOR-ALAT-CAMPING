<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    protected $table = 'payments';

    protected $fillable = ([
        'user_id',
        'payable_type',
        'payable_id',
        'midtrans_order_id',
        'snap_token',
        'gross_amount',
        'payment_type',
        'transaction_status',
        'raw_webhook_payload',
        'paid_at',
        'expired_at',
    ]);

    
}

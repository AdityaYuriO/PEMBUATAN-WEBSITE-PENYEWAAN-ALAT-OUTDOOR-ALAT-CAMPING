<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Payments extends Model
{
    protected $table = 'payments';

    protected $fillable = [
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
    ];

    protected $casts = [
        'gross_amount'        => 'integer',
        'raw_webhook_payload' => 'array',
        'paid_at'             => 'datetime',
        'expired_at'          => 'datetime',
    ];

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isPaid(): bool
    {
        return $this->transaction_status === 'settlement';
    }
}

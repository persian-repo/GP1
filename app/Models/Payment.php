<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'gateway', 'authority', 'amount', 'currency',
        'status', 'ref_id', 'card_pan', 'gateway_response', 'paid_at',
    ];

    protected $casts = [
        'amount'           => 'integer',
        'gateway_response' => 'array',
        'paid_at'          => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
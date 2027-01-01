<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'national_code',
        'is_active',
        'first_purchase_at',
        'last_purchase_at',
        'total_orders',
        'total_spent',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'first_purchase_at' => 'datetime',
        'last_purchase_at' => 'datetime',
        'total_orders' => 'integer',
        'total_spent' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}

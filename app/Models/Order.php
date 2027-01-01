<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'tracking_code',

        'subtotal',
        'discount_amount',
        
        'shipping_cost',
        'shipping_distance_km',
        'shipping_type',

        'total_amount',

        'status',
        'payment_method',
        'payment_status',

        'shipping_recipient_name',
        'shipping_phone',
        'shipping_address_line1',
        'shipping_address_line2',
        'shipping_city',
        'shipping_state',
        'shipping_postal_code',
        'shipping_country',

        'shipping_latitude',      
        'shipping_longitude',

        'estimated_delivery_date',
        'actual_delivery_date',
        'warehouse_id',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'discount_amount' => 'integer',
        'shipping_latitude'   => 'decimal:7',   
        'shipping_longitude'  => 'decimal:7',
        'shipping_cost' => 'integer',
        'total_amount' => 'integer',
        'estimated_delivery_date' => 'datetime',
        'actual_delivery_date' => 'datetime',

        'shipping_cost'        => 'integer',
        'shipping_distance_km' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Tracking Code Generator
    |--------------------------------------------------------------------------
    */

    public static function generateTrackingCode(): string
    {
        do {
            $code = strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));
        } while (self::where('tracking_code', $code)->exists());

        return $code;
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /*
    |--------------------------------------------------------------------------
    | Stock Handling
    |--------------------------------------------------------------------------
    */

    public function reduceProductStock(): void
    {
        foreach ($this->items as $item) {
            $product = $item->product;

            if ($product && $product->hasStock($item->quantity)) {
                $product->decreaseStock($item->quantity);
            }
        }
    }

    public function restoreProductStock(): void
    {
        foreach ($this->items as $item) {
            $product = $item->product;

            if ($product) {
                $product->increaseStock($item->quantity);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Date Accessors
    |--------------------------------------------------------------------------
    */

    public function getCreatedAtFormattedAttribute(): ?string
    {
        return $this->created_at?->format('Y-m-d H:i');
    }

    public function getUpdatedAtFormattedAttribute(): ?string
    {
        return $this->updated_at?->format('Y-m-d H:i');
    }

    public function getEstimatedDeliveryDateFormattedAttribute(): ?string
    {
        return $this->estimated_delivery_date?->format('Y-m-d');
    }

    public function getActualDeliveryDateFormattedAttribute(): ?string
    {
        return $this->actual_delivery_date?->format('Y-m-d');
    }

        
    public function isIntraCityShipping(): bool
    {
        return $this->shipping_type === 'intra_city';
    }

    public function isInterCityShipping(): bool
    {
        return $this->shipping_type === 'inter_city';
    }

    public function getShippingTypeLabelAttribute(): string
    {
        return match ($this->shipping_type) {
            'intra_city' => 'درون‌شهری',
            'inter_city' => 'بین‌شهری',
            default      => 'نامشخص',
        };
    }                                                       
}

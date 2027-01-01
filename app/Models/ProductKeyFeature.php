<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductKeyFeature extends Model
{
    use HasFactory;

    protected $table = 'product_key_features';

    protected $fillable = [
        'product_id',
        'title',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // محصول مربوطه
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    // مرتب سازی پیشفرض
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}

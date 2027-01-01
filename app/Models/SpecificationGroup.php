<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecificationGroup extends Model
{
    use HasFactory;

    protected $table = 'specification_groups';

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

    // محصول
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // آیتم های مشخصات
    public function items()
    {
        return $this->hasMany(SpecificationItem::class)->ordered();
    }

        public function specificationItems()
    {
        return $this->hasMany(SpecificationItem::class)->ordered();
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

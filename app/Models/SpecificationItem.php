<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecificationItem extends Model
{
    use HasFactory;

    protected $table = 'specification_items';

    protected $fillable = [
        'specification_group_id',
        'title',
        'value',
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

    // گروه والد
    public function group()
    {
        return $this->belongsTo(SpecificationGroup::class, 'specification_group_id');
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

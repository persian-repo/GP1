<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = [
        'title',
        'slug',
        'parent_id',
        'icon',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // دسته والد
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // زیر دسته‌ها
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */


    public function getIconUrlAttribute(): ?string
    {
        $icon = trim((string) $this->icon);

        if ($icon === '') {
            return null;
        }

        // آدرس کامل
        if (filter_var($icon, FILTER_VALIDATE_URL)) {
            return $icon;
        }

        // حذف storage/ یا / ابتدایی در صورت وجود
        $icon = preg_replace('#^/?storage/#', '', $icon);

        // اگر مسیر شامل categories نیست
        if (!str_starts_with($icon, 'categories/')) {
            $icon = 'categories/' . ltrim($icon, '/');
        }

        return asset('storage/' . $icon);
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'title',
        'slug',
        'sku',
        'price',
        'cost',
        'stock',
        'is_active',
        'thumbnail',
        'description',
        'category_id',
        'discount_price',
    ];

    protected $casts = [
        'price' => 'integer',
        'cost' => 'integer',
        'stock' => 'integer',
        'is_active' => 'boolean',
        'discount_price' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // دسته بندی محصول
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // گالری تصاویر
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    // ویژگی های کلیدی محصول
    public function keyFeatures()
    {
        return $this->hasMany(ProductKeyFeature::class)->orderBy('order');
    }

    // گروه های مشخصات فنی
    public function specGroups()
    {
        return $this->hasMany(SpecificationGroup::class)->orderBy('order');
    }

    // کامنت‌ها (polymorphic)
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable')
            ->where('approved', true)
            ->whereNull('parent_id')
            ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | روابط سفارش و فروش
    |--------------------------------------------------------------------------
    */

    // آیتم های سفارش
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // سفارش‌هایی که این محصول در آنها بوده
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot([
                'quantity',
                'unit_price',
                'discount_percentage',
                'discount_amount',
                'total_price'
            ])
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Blog Relations
    |--------------------------------------------------------------------------
    */

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_product');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    // محصولات فعال
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // محصولات قابل فروش
    public function scopeAvailable($query)
    {
        return $query
            ->where('is_active', true)
            ->where('stock', '>', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Inventory Methods
    |--------------------------------------------------------------------------
    */

    // بررسی موجودی کافی
    public function hasStock(int $quantity = 1): bool
    {
        return $this->stock >= $quantity;
    }

    // کاهش موجودی 
    public function decreaseStock(int $quantity = 1): bool
    {
        if ($this->stock < $quantity) {
            return false;
        }

        $this->decrement('stock', $quantity);

        return true;
    }


    // افزایش موجودی (مثلاً در لغو سفارش)
    public function increaseStock(int $quantity = 1): void
    {
        $this->increment('stock', $quantity);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    // لینک صفحه محصول
    public function getUrlAttribute()
    {
        return url('/product/' . $this->slug);
    }

    // مسیر تصویر اصلی
    public function getThumbnailUrlAttribute()
    {
        if (!$this->thumbnail) {
            return asset('images/no-image.png');
        }

        return asset('storage/products/' . $this->thumbnail);
    }

    // وضعیت موجودی برای نمایش
    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return 'ناموجود';
        }

        if ($this->stock <= 5) {
            return 'رو به اتمام';
        }

        return 'موجود';
    }
    /**
 * بارگذاری هم‌زمان میانگین امتیاز و تعداد نظرات تأییدشده (فقط نظرهای اصلی)
 */
    public function scopeWithRatingStats($query)
    {
        return $query
            ->withCount([
                'comments as reviews_count' => fn ($q) => $q
                    ->where('approved', true)
                    ->whereNull('parent_id'),
            ])
            ->withAvg([
                'comments as average_rating' => fn ($q) => $q
                    ->where('approved', true)
                    ->whereNull('parent_id'),
            ], 'rating');
    }
    // آیا محصول قابل خرید است؟
    public function getIsAvailableAttribute(): bool
    {
        return $this->is_active && $this->stock > 0;
    }
}

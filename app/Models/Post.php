<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'status',
        'is_featured',
        'views_count',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'views_count' => 'integer',
        'published_at' => 'datetime',
    ];

    protected $attributes = [
        'views_count' => 0,
    ];

    protected $appends = [
        'url',
        'thumbnail_url',
        'reading_time',
    ];

    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {

            if (!$post->slug) {
                $post->slug = Str::slug($post->title);
            }

            if (!$post->published_at && $post->status === 'published') {
                $post->published_at = now();
            }

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function categories()
    {
        return $this->belongsToMany(PostCategory::class, 'post_category_post');
    }

    public function tags()
    {
        return $this->belongsToMany(PostTag::class, 'post_post_tag');
    }

    public function images()
    {
        return $this->hasMany(PostImage::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'post_product');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePublished($query)
    {
        return $query
            ->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeLatestPublished($query)
    {
        return $query->published()->latest('published_at');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getUrlAttribute()
    {
        return route('blog.show', $this->slug);
    }

    public function getThumbnailUrlAttribute()
    {
        if (!$this->thumbnail) {
            return asset('images/no-image.jpg');
        }

        return asset('storage/' . $this->thumbnail);
    }

    public function getReadingTimeAttribute()
    {
        if (!$this->content) {
            return 1;
        }

        $wordCount = str_word_count(strip_tags($this->content));

        return max(1, ceil($wordCount / 200));
    }

    public function getContentHtmlAttribute()
    {
        if (!$this->content) {
            return null;
        }

        $content = $this->content;

        // lazy load تصاویر
        $content = str_replace('<img', '<img loading="lazy"', $content);

        return $content;
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */
    /**
 * آدرس کامل تصویر شاخص — از thumbnail یا اولین تصویر gallery

    public function getThumbnailUrlAttribute(): ?string
    {
        if (!empty($this->thumbnail)) {
            return asset('storage/posts/' . $this->thumbnail);
        }

        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            $img = $this->images->firstWhere('image') ?? $this->images->first();
            if ($img && !empty($img->image)) {
                return asset('storage/posts/' . $img->image);
            }
        }

        return null;
    }
     */    
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function getSchemaAttribute()
    {
        return [
            "@context" => "https://schema.org",
            "@type" => "Article",
            "headline" => $this->title,
            "description" => $this->excerpt,
            "image" => $this->thumbnail_url,
            "author" => [
                "@type" => "Person",
                "name" => optional($this->author)->name
            ],
            "datePublished" => optional($this->published_at)->toIso8601String(),
            "dateModified" => $this->updated_at->toIso8601String(),
            "mainEntityOfPage" => $this->url
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'comments';

    protected $fillable = [
        'commentable_id',
        'commentable_type',
        'user_id',
        'name',
        'email',
        'message',
        'rating',
        'approved',
        'parent_id',
        'is_admin',
    ];

    protected $casts = [
        'approved' => 'boolean',
        'is_admin' => 'boolean',
        'rating' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // مدل قابل کامنت‌گذاری: Product یا Post
    public function commentable()
    {
        return $this->morphTo();
    }

    // کاربر ثبت‌کننده کامنت، در صورت لاگین بودن
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // کامنت والد
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    // پاسخ‌های این کامنت
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')
            ->oldest();
    }

    // پاسخ‌های تأییدشده این کامنت
    public function approvedReplies()
    {
        return $this->hasMany(Comment::class, 'parent_id')
            ->where('approved', true)
            ->oldest();
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('approved', false);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeAdmin($query)
    {
        return $query->where('is_admin', true);
    }

    public function scopeUsers($query)
    {
        return $query->where('is_admin', false);
    }
}

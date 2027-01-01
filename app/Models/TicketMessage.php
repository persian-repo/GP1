<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketMessage extends Model
{
    use HasFactory;

    protected $table = 'ticket_messages';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'is_admin',
        'message',
    ];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // تیکت مربوطه
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    // کاربری که پیام را ارسال کرده (nullable)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // فایل‌های پیوست این پیام
    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class)
            ->orderByDesc('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    // پیام‌های ادمین
    public function scopeFromAdmin($query)
    {
        return $query->where('is_admin', true);
    }

    // پیام‌های کاربر
    public function scopeFromUser($query)
    {
        return $query->where('is_admin', false);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    // آیا این پیام توسط ادمین ارسال شده؟
    public function isFromAdmin(): bool
    {
        return $this->is_admin === true;
    }

    // آیا این پیام توسط کاربر ارسال شده؟
    public function isFromUser(): bool
    {
        return $this->is_admin === false;
    }
}

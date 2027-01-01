<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    protected $fillable = [
        'ticket_number',
        'user_id',
        'order_id',
        'subject',
        'status',
        'priority',
        'last_reply_at',
        'closed_at',
    ];

    protected $casts = [
        'last_reply_at' => 'datetime',
        'closed_at'     => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($ticket) {
            // تولید خودکار شماره تیکت در صورت عدم ارسال
            if (!$ticket->ticket_number) {
                $ticket->ticket_number = 'TCK-' . now()->format('Ymd') . '-' . strtoupper(uniqid());
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // کاربر صاحب تیکت
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // سفارش مرتبط (اختیاری)
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // پیام‌های تیکت
    public function messages()
    {
        return $this->hasMany(TicketMessage::class)->oldest();
    }

    // آخرین پیام
    public function latestMessage()
    {
        return $this->hasOne(TicketMessage::class)->latestOfMany();
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'high');
    }

    public function scopeLatestActivity($query)
    {
        return $query->orderByDesc('last_reply_at');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    public function close(): bool
    {
        return $this->update([
            'status'    => 'closed',
            'closed_at' => now(),
        ]);
    }

    public function reopen(): bool
    {
        return $this->update([
            'status'    => 'open',
            'closed_at' => null,
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    protected $fillable = ['phone', 'code', 'attempts', 'expires_at', 'used_at', 'ip'];

    protected $casts = [
        'attempts'   => 'integer',
        'expires_at' => 'datetime',
        'used_at'    => 'datetime',
    ];

    public function isUsable(): bool
    {
        return $this->used_at === null && $this->expires_at->isFuture();
    }
}
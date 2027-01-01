<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * آدرس کش مشترک بین مدل و سرویس
     */
    public const CACHE_KEY = 'settings.all';

    protected static function booted(): void
    {
        // هر تغییر → باطل کردن کش
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * خواندن یک تنظیم
     */
    public static function get(string $key, $default = null)
    {
        return app(\App\Services\Settings\SettingsService::class)->get($key, $default);
    }

    /**
     * نوشتن یک تنظیم
     */
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_null($value) ? null : (string) $value]
        );
    }
}
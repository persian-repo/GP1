<?php

namespace App\Providers;

use App\Services\Settings\SettingsService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class);
    }

    public function boot(): void
    {
        // در کنسول (config:cache, queue:work, migrate) نیازی به override نیست
        if ($this->app->runningInConsole() && ! $this->app->runningUnitTests()) {
            return;
        }

        try {
            if (! Schema::hasTable('settings')) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        // ─── Override کردن config بر اساس تنظیمات ذخیره‌شده ───
        $service = $this->app->make(SettingsService::class);

        foreach (config('settings.groups', []) as $group) {
            foreach ($group['fields'] ?? [] as $key => $field) {
                if (empty($field['config_key'])) {
                    continue;
                }

                $value = $service->get($key);

                if ($value !== null) {
                    config([$field['config_key'] => $value]);
                }
            }
        }
    }
}
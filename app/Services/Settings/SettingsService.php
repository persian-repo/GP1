<?php

namespace App\Services\Settings;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SettingsService
{
    private ?array $loaded = null;

    /**
     * خواندن یک تنظیم با کست بر اساس نوع
     */
    public function get(string $key, $default = null)
    {
        $all = $this->loadAll();

        if (array_key_exists($key, $all) && $all[$key] !== null) {
            return $this->castValue($key, $all[$key]);
        }

        // fallback به default از config
        return $default ?? $this->getDefault($key);
    }

    /**
     * نوشتن یک تنظیم
     */
    public function set(string $key, $value): void
    {
        Setting::set($key, $value);
        $this->loaded = null;   // cache داخلی هم پاک شود
    }

    /**
     * نوشتن چند تنظیم یک‌جا
     */
    public function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::set($key, $value);
        }
        $this->loaded = null;
    }

    /**
     * همه‌ی تنظیمات (شامل defaultهای config برای فیلدهایی که در DB نیستند)
     */
    public function all(): array
    {
        $fromDb = $this->loadAll();
        $result = [];

        foreach (config('settings.groups', []) as $group) {
            foreach ($group['fields'] ?? [] as $key => $field) {
                $result[$key] = array_key_exists($key, $fromDb) && $fromDb[$key] !== null
                    ? $this->castValue($key, $fromDb[$key])
                    : ($field['default'] ?? null);
            }
        }

        return $result;
    }

    /**
     * بارگذاری از کش یا DB
     */
    private function loadAll(): array
    {
        if ($this->loaded !== null) {
            return $this->loaded;
        }

        $this->loaded = Cache::rememberForever(Setting::CACHE_KEY, function () {
            try {
                if (! Schema::hasTable('settings')) {
                    return [];
                }
                return Setting::pluck('value', 'key')->toArray();
            } catch (\Throwable) {
                return [];
            }
        });

        return $this->loaded;
    }

    /**
     * کست بر اساس نوع تعریف‌شده در config
     */
    private function castValue(string $key, $value)
    {
        $type = $this->fieldType($key);

        return match ($type) {
            'number' => is_numeric($value) ? (float) $value : $value,
            'bool'   => (bool) (int) $value,
            default  => $value,
        };
    }

    private function getDefault(string $key)
    {
        foreach (config('settings.groups', []) as $group) {
            if (isset($group['fields'][$key])) {
                return $group['fields'][$key]['default'] ?? null;
            }
        }
        return null;
    }

    private function fieldType(string $key): string
    {
        foreach (config('settings.groups', []) as $group) {
            if (isset($group['fields'][$key]['type'])) {
                return $group['fields'][$key]['type'];
            }
        }
        return 'string';
    }
}
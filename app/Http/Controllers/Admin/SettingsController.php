<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    /* ═══════════════════════════════════════════
       نمایش صفحه تنظیمات
       ═══════════════════════════════════════════ */
    public function index()
    {
        $groups = config('settings.groups', []);

        // مرتب‌سازی بر اساس order
        uasort($groups, fn ($a, $b) => ($a['order'] ?? 99) <=> ($b['order'] ?? 99));

        // مقادیر فعلی (DB + defaults از config)
        $values = app(\App\Services\Settings\SettingsService::class)->all();

        return view('admin.settings.index', compact('groups', 'values'));
    }

    /* ═══════════════════════════════════════════
       ذخیره همه تنظیمات
       ═══════════════════════════════════════════ */
    public function update(Request $request)
    {
        $groups = config('settings.groups', []);

        foreach ($groups as $group) {
            foreach ($group['fields'] ?? [] as $key => $field) {
                $type = $field['type'] ?? 'string';
                $name = $key;

                // ─── حذف تصویر ───
                if ($type === 'image' && $request->boolean("_remove_{$name}")) {
                    $old = Setting::get($key);
                    if ($old && Storage::disk('public')->exists($old)) {
                        Storage::disk('public')->delete($old);
                    }
                    Setting::set($key, null);
                    continue;
                }

                // ─── آپلود تصویر جدید ───
                if ($type === 'image' && $request->hasFile($name)) {
                    $old = Setting::get($key);
                    if ($old && Storage::disk('public')->exists($old)) {
                        Storage::disk('public')->delete($old);
                    }
                    $path = $request->file($name)->store('settings', 'public');
                    Setting::set($key, $path);
                    continue;
                }

                // ─── بقیه انواع ───
                if ($type === 'image') {
                    // فایل جدید نیامده و حذف هم نخواسته → همان قبلی می‌ماند
                    continue;
                }

                if ($type === 'bool') {
                    Setting::set($key, $request->boolean($name) ? 1 : 0);
                    continue;
                }

                // رشته / عدد / textarea / select / color / password
                $value = $request->input($name);

                // اگر عدد بود و خالی نبود، validate نرم
                if ($type === 'number' && $value !== '' && $value !== null && ! is_numeric($value)) {
                    $value = $field['default'] ?? 0;
                }

                Setting::set($key, $value);
            }
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'تنظیمات با موفقیت ذخیره شد.');
    }
}
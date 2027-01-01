<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HomePageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HomePageSectionController extends Controller
{
    public const TYPES_BY_PAGE = [
        'home' => ['hero_slider', 'banner', 'category_grid', 'product_slider', 'post_slider', 'custom_html'],
        'blog' => ['hero_slider', 'banner', 'featured_posts', 'posts_list', 'popular_posts', 'newsletter', 'custom_html'],
    ];

    private const DEFAULTS_BY_PAGE = [
        'home' => [
            'hero_slider'    => ['title' => 'هیرو اسلایدر', 'data' => ['slides' => []]],
            'banner'         => ['title' => 'بنرها',        'data' => ['banners' => []]],
            'category_grid'  => ['title' => 'دسته‌بندی‌ها', 'data' => ['limit' => 8, 'parent_id' => null]],
            'product_slider' => ['title' => 'محصولات ویژه', 'data' => ['sort' => 'latest', 'limit' => 8, 'category_id' => null]],
            'post_slider'    => ['title' => 'آخرین مقالات', 'data' => ['sort' => 'latest', 'limit' => 6]],
            'custom_html'    => ['title' => 'HTML سفارشی',  'data' => ['html' => '']],
        ],
        'blog' => [
            'hero_slider'    => ['title' => 'هیرو',            'data' => ['slides' => []]],
            'banner'         => ['title' => 'بنرها',           'data' => ['banners' => []]],
            'featured_posts' => ['title' => 'مقالات ویژه',     'data' => ['limit' => 3]],
            'posts_list'     => ['title' => 'لیست مقالات',     'data' => ['per_page' => 9]],
            'popular_posts'  => ['title' => 'پربازدیدترین‌ها', 'data' => ['limit' => 6]],
            'newsletter'     => ['title' => 'خبرنامه',         'data' => [
                'heading'     => 'عضویت در خبرنامه',
                'description' => 'جدیدترین مقالات را در ایمیل خود دریافت کنید.',
                'button_text' => 'عضویت',
            ]],
            'custom_html'    => ['title' => 'HTML سفارشی',      'data' => ['html' => '']],
        ],
    ];

    /* ═══════════════════════════════════════════
       استخراج page از route name
       ═══════════════════════════════════════════ */
    private function resolvePage(Request $request): string
    {
        $name = $request->route()?->getName() ?? '';
        return str_contains($name, 'blog-sections') ? 'blog' : 'home';
    }

    private function cacheKey(string $page): string
    {
        return "page_sections_{$page}";
    }

    /* ═══════════════════════════════════════════
       Index
       ═══════════════════════════════════════════ */
    public function index(Request $request)
    {
        $page = $this->resolvePage($request);

        $sections   = HomePageSection::query()->forPage($page)->ordered()->get();
        $categories = $page === 'home'
            ? Category::active()->orderBy('title')->get(['id', 'title'])
            : collect();

        $availableTypes = self::TYPES_BY_PAGE[$page] ?? self::TYPES_BY_PAGE['home'];

        return view('admin.home-page-sections.index', compact(
            'sections',
            'categories',
            'page',
            'availableTypes'
        ));
    }

    /* ═══════════════════════════════════════════
       Store
       ═══════════════════════════════════════════ */
    public function store(Request $request)
    {
        $page    = $this->resolvePage($request);
        $allowed = self::TYPES_BY_PAGE[$page] ?? [];

        $data = $request->validate([
            'type' => ['required', Rule::in($allowed)],
        ]);

        $defaults = self::DEFAULTS_BY_PAGE[$page][$data['type']] ?? null;
        if (!$defaults) {
            return response()->json(['success' => false, 'message' => 'نوع سکشن نامعتبر است.'], 422);
        }

        $section = HomePageSection::create([
            'page'       => $page,
            'title'      => $defaults['title'],
            'slug'       => $this->uniqueSlug($data['type']),
            'type'       => $data['type'],
            'data'       => $defaults['data'],
            'sort_order' => (HomePageSection::forPage($page)->max('sort_order') ?? 0) + 1,
            'is_active'  => true,
        ]);

        $this->forgetCache($page);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'id' => $section->id]);
        }

        return back()->with('success', 'سکشن جدید اضافه شد.');
    }

    /* ═══════════════════════════════════════════
       Update
       ═══════════════════════════════════════════ */
    public function update(Request $request, HomePageSection $section)
    {
        $page = $this->resolvePage($request);

        // امنیت: سکشن باید متعلق به همان صفحه باشد
        abort_unless($section->page === $page, 404);

        $request->merge([
            'starts_at' => $request->filled('starts_at') ? $request->starts_at : null,
            'ends_at'   => $request->filled('ends_at')   ? $request->ends_at   : null,
        ]);

        $validated = $request->validate([
            'title'     => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at'   => ['nullable', 'date', 'after_or_equal:starts_at'],
            'data'      => ['nullable', 'array'],
        ], [
            'title.required'         => 'عنوان سکشن نمی‌تواند خالی باشد.',
            'ends_at.after_or_equal' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
        ]);

        $section->update($validated);
        $this->forgetCache($page);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'section' => $section->fresh()]);
        }

        return back()->with('success', 'ذخیره شد.');
    }

    /* ═══════════════════════════════════════════
       Quick Toggle
       ═══════════════════════════════════════════ */
    public function quickToggle(Request $request, HomePageSection $section)
    {
        $page = $this->resolvePage($request);
        abort_unless($section->page === $page, 404);

        $request->validate(['is_active' => ['required', 'boolean']]);
        $section->update(['is_active' => $request->boolean('is_active')]);
        $this->forgetCache($page);

        return response()->json(['success' => true]);
    }

    /* ═══════════════════════════════════════════
       Upload Image
       ═══════════════════════════════════════════ */
    public function uploadImage(Request $request, HomePageSection $section)
    {
        $page = $this->resolvePage($request);
        abort_unless($section->page === $page, 404);

        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ], [
            'image.image' => 'فایل باید تصویر باشد.',
            'image.max'   => 'حجم تصویر نباید بیش از ۵ مگابایت باشد.',
        ]);

        $file = $request->file('image');
        $filename = 'section-' . $section->id . '-' . Str::lower(Str::random(12)) . '.' . $file->extension();
        $file->storeAs('homepage', $filename, 'public');

        return response()->json([
            'success' => true,
            'path'    => 'homepage/' . $filename,
            'url'     => asset('storage/homepage/' . $filename),
        ]);
    }

    /* ═══════════════════════════════════════════
       Reorder
       ═══════════════════════════════════════════ */
    public function reorder(Request $request)
    {
        $page = $this->resolvePage($request);

        $validated = $request->validate([
            'sections'              => ['required', 'array', 'min:1'],
            'sections.*.id'         => ['required', 'integer', 'exists:home_page_sections,id'],
            'sections.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['sections'] as $item) {
                HomePageSection::whereKey($item['id'])->update([
                    'sort_order' => $item['sort_order'],
                ]);
            }
        });

        $this->forgetCache($page);

        return response()->json(['success' => true]);
    }

    /* ═══════════════════════════════════════════
       Duplicate
       ═══════════════════════════════════════════ */
    public function duplicate(Request $request, HomePageSection $section)
    {
        $page = $this->resolvePage($request);
        abort_unless($section->page === $page, 404);

        $new = $section->replicate();
        $new->title      = $section->title . ' (کپی)';
        $new->slug       = $this->uniqueSlug($section->slug . '-copy');
        $new->sort_order = (HomePageSection::forPage($page)->max('sort_order') ?? 0) + 1;
        $new->is_active  = false;
        $new->save();

        $this->forgetCache($page);

        return response()->json(['success' => true, 'id' => $new->id]);
    }

    /* ═══════════════════════════════════════════
       Destroy
       ═══════════════════════════════════════════ */
    public function destroy(Request $request, HomePageSection $section)
    {
        $page = $this->resolvePage($request);
        abort_unless($section->page === $page, 404);

        $this->cleanupImages($section);
        $section->delete();
        $this->forgetCache($page);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'سکشن حذف شد.');
    }

    /* ═══════════════════════════════════════════
       Helpers
       ═══════════════════════════════════════════ */
    private function uniqueSlug(string $base): string
    {
        $slug = Str::slug($base) ?: 'section-' . Str::lower(Str::random(8));
        $i = 1;
        while (HomePageSection::where('slug', $slug)->exists()) {
            $slug = Str::slug($base) . '-' . $i++;
        }
        return $slug;
    }

    private function forgetCache(string $page): void
    {
        Cache::forget($this->cacheKey($page));
        Cache::forget('home_page_sections'); // سازگاری با نسخه قدیمی
    }

    private function cleanupImages(HomePageSection $section): void
    {
        $paths = [];
        $data  = $section->data ?? [];

        foreach (($data['slides'] ?? []) as $s) {
            if (!empty($s['bg_image'])) $paths[] = $s['bg_image'];
        }
        foreach (($data['banners'] ?? []) as $b) {
            if (!empty($b['image'])) $paths[] = $b['image'];
        }

        foreach ($paths as $path) {
            if (str_starts_with($path, 'homepage/')) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\HomePageSection;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{
    /* ═══════════════════════════════════════════
       مجله — بر اساس سکشن‌ها
       ═══════════════════════════════════════════ */
    public function index(Request $request)
    {
        // ۱. سکشن‌ها (تعریف) — cache
        $sectionDefs = Cache::remember('page_sections_blog', 60, function () {
            return HomePageSection::visible()
                ->forPage('blog')
                ->ordered()
                ->get();
        });

        // ۲. resolve items — هر request تازه (برای pagination)
        $sections = $sectionDefs->map(function ($section) {
            $section->items = $this->resolveBlogSection($section);
            return $section;
        });

        // ۳. Fallback — اگر هیچ سکشنی نیست، آخرین مقالات رو نشون بده
        if ($sections->isEmpty()) {
            $sections = collect([$this->buildFallbackSection()]);
        }

        return view('front.blog.index', compact('sections'));
    }

    /**
     * سکشن پیش‌فرض وقتی ادمین هنوز سکشنی برای مجله نساخته
     */
    private function buildFallbackSection(): HomePageSection
    {
        $section = new HomePageSection([
            'title'     => 'آخرین مقالات',
            'slug'      => 'fallback-latest-posts',
            'type'      => 'posts_list',
            'data'      => ['per_page' => 9],
            'is_active' => true,
        ]);

        $section->items = Post::query()
            ->where('status', 'published')
            ->with(['images', 'author'])
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return $section;
    }

    /* ═══════════════════════════════════════════
       نمایش یک مقاله
       ═══════════════════════════════════════════ */
    public function show(string $slug)
    {
        $post = Post::where('status', 'published')
            ->where('slug', $slug)
            ->with(['images', 'author', 'categories'])
            ->firstOrFail();

        // افزایش بازدید (بدون event برای سادگی)
        $post->increment('views_count');

        $related = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->with(['images', 'author'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('front.blog.show', compact('post', 'related'));
    }

    /* ═══════════════════════════════════════════
       Resolve سکشن‌های مجله
       ═══════════════════════════════════════════ */
    private function resolveBlogSection(HomePageSection $section)
    {
        $data = $section->data ?? [];

        switch ($section->type) {
            case 'hero_slider':
                return $data['slides'] ?? [];

            case 'banner':
                return $data['banners'] ?? [];

            case 'featured_posts':
                return Post::where('status', 'published')
                    ->with(['images', 'author'])
                    ->latest('published_at')
                    ->limit((int) ($data['limit'] ?? 3))
                    ->get();

            case 'posts_list':
                // این سکشن از ?page استفاده می‌کند
                return Post::where('status', 'published')
                    ->with(['images', 'author'])
                    ->latest('published_at')
                    ->paginate((int) ($data['per_page'] ?? 9))
                    ->withQueryString();

            case 'popular_posts':
                return Post::where('status', 'published')
                    ->with(['images', 'author'])
                    ->orderByDesc('views_count')
                    ->limit((int) ($data['limit'] ?? 6))
                    ->get();

            case 'newsletter':
                return [
                    'heading'     => $data['heading']     ?? 'عضویت در خبرنامه',
                    'description' => $data['description'] ?? '',
                    'button_text' => $data['button_text'] ?? 'عضویت',
                ];

            case 'custom_html':
                return $data['html'] ?? null;

            default:
                return collect();
        }
    }
}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\HomeSectionResource;
use App\Http\Resources\V1\PostResource;
use App\Models\HomePageSection;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $sectionDefs = Cache::remember('api_page_sections_blog', 60, function () {
            return HomePageSection::visible()->forPage('blog')->ordered()->get();
        });

        $sections = $sectionDefs->map(function ($section) {
            $section->items = $this->resolveBlogSection($section);
            return $section;
        });

        if ($sections->isEmpty()) {
            $sections = collect([$this->buildFallbackSection()]);
        }

        return response()->json([
            'success'  => true,
            'sections' => HomeSectionResource::collection($sections)->resolve(),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $post = Post::where('status', 'published')
            ->where('slug', $slug)
            ->with(['images', 'author', 'categories'])
            ->firstOrFail();

        $post->increment('views_count');

        $related = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->with(['images', 'author'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => new PostResource($post),
            'related' => PostResource::collection($related)->resolve(),
        ]);
    }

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
            ->paginate(9);

        return $section;
    }

    private function resolveBlogSection(HomePageSection $section)
    {
        $data = $section->data ?? [];

        return match ($section->type) {
            'hero_slider'    => $data['slides'] ?? [],
            'banner'         => $data['banners'] ?? [],
            'featured_posts' => Post::where('status', 'published')
                ->with(['images', 'author'])
                ->latest('published_at')
                ->limit((int) ($data['limit'] ?? 3))
                ->get(),
            'posts_list'     => Post::where('status', 'published')
                ->with(['images', 'author'])
                ->latest('published_at')
                ->paginate((int) ($data['per_page'] ?? 9)),
            'popular_posts'  => Post::where('status', 'published')
                ->with(['images', 'author'])
                ->orderByDesc('views_count')
                ->limit((int) ($data['limit'] ?? 6))
                ->get(),
            'newsletter'     => [
                'heading'     => $data['heading']     ?? 'عضویت در خبرنامه',
                'description' => $data['description'] ?? '',
                'button_text' => $data['button_text'] ?? 'عضویت',
            ],
            'custom_html'    => $data['html'] ?? null,
            default          => collect(),
        };
    }
}
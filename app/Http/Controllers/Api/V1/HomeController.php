<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\HomeSectionResource;
use App\Models\Category;
use App\Models\HomePageSection;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(): JsonResponse
    {
        $sections = Cache::remember('api_home_page_sections', 60, function () {
            return HomePageSection::visible()->ordered()->get()->map(function ($section) {
                $section->items = $this->resolveSection($section);
                return $section;
            });
        });

        return response()->json([
            'success'  => true,
            'sections' => HomeSectionResource::collection($sections)->resolve(),
        ]);
    }

    private function resolveSection(HomePageSection $section)
    {
        return match ($section->type) {
            'hero_slider'    => $section->data['slides'] ?? [],
            'banner'         => $section->data['banners'] ?? [],
            'product_slider' => $this->getProducts($section),
            'category_grid'  => $this->getCategories($section),
            'post_slider'    => $this->getPosts($section),
            'custom_html'    => $section->data['html'] ?? null,
            default          => [],
        };
    }

    private function getProducts(HomePageSection $section)
    {
        $data = $section->data ?? [];
        $query = Product::active()->with(['images', 'category']);

        if (!empty($data['category_id'])) {
            $query->where('category_id', $data['category_id']);
        }

        switch ($data['sort'] ?? 'latest') {
            case 'price_asc':  $query->orderBy('price'); break;
            case 'price_desc': $query->orderByDesc('price'); break;
            case 'popular':    $query->orderByDesc('views'); break;
            case 'random':     $query->inRandomOrder(); break;
            case 'latest':
            default:           $query->latest();
        }

        return $query->limit($data['limit'] ?? 8)->get();
    }

    private function getCategories(HomePageSection $section)
    {
        $data = $section->data ?? [];
        $query = Category::active();

        if (!empty($data['parent_id'])) {
            $query->where('parent_id', $data['parent_id']);
        } else {
            $query->whereNull('parent_id');
        }

        return $query->orderBy('order')->limit($data['limit'] ?? 8)->get();
    }

    private function getPosts(HomePageSection $section)
    {
        $data = $section->data ?? [];
        $query = Post::query()->where('status', 'published')->with(['images', 'author']);

        if (($data['sort'] ?? null) === 'popular') {
            $query->orderByDesc('views_count');
        } else {
            $query->latest('published_at');
        }

        return $query->limit($data['limit'] ?? 6)->get();
    }
}
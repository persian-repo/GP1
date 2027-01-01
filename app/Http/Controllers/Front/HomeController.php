<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\HomePageSection;
use App\Models\Product;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $sections = Cache::remember('home_page_sections', 60, function () {

            $sections = HomePageSection::visible()
                ->ordered()
                ->get();

            return $sections->map(function ($section) {

                $section->items = $this->resolveSection($section);

                return $section;
            });

        });

        return view('front.home.index', compact('sections'));
    }

    /*
    |--------------------------------------------------------------------------
    | Resolve section type
    |--------------------------------------------------------------------------
    */

    private function resolveSection(HomePageSection $section)
    {
        switch ($section->type) {

            case 'hero_slider':
                return $section->data['slides'] ?? [];

            case 'banner':
                return $section->data['banners'] ?? [];

            case 'product_slider':
                return $this->getProducts($section);

            case 'category_grid':
                return $this->getCategories($section);

            case 'post_slider':
                return $this->getPosts($section);

            case 'custom_html':
                return $section->data['html'] ?? null;

            default:
                return [];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    */

    private function getProducts(HomePageSection $section)
    {
        $data = $section->data ?? [];

        $query = Product::active()
            ->with(['images', 'category']);

        if (!empty($data['category_id'])) {
            $query->where('category_id', $data['category_id']);
        }

        switch ($data['sort'] ?? null) {

            case 'latest':
                $query->latest();
                break;

            case 'price_asc':
                $query->orderBy('price');
                break;

            case 'price_desc':
                $query->orderByDesc('price');
                break;

            case 'popular':
                $query->orderByDesc('views');
                break;

            case 'random':
                $query->inRandomOrder();
                break;

            default:
                $query->latest();
        }

        return $query
            ->limit($data['limit'] ?? 8)
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */

    private function getCategories(HomePageSection $section)
    {
        $data = $section->data ?? [];

        $query = Category::active();

        if (!empty($data['parent_id'])) {
            $query->where('parent_id', $data['parent_id']);
        } else {
            $query->whereNull('parent_id');
        }

        return $query
            ->orderBy('order')
            ->limit($data['limit'] ?? 8)
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Posts
    |--------------------------------------------------------------------------
    */

    private function getPosts(HomePageSection $section)
    {
        $data = $section->data ?? [];

        $query = Post::query()
            ->where('status', 'published')
            ->with(['images', 'author']);

        switch ($data['sort'] ?? null) {

            case 'popular':
                $query->orderByDesc('views_count');
                break;

            default:
                $query->latest('published_at');
        }

        return $query
            ->limit($data['limit'] ?? 6)
            ->get();
    }
}

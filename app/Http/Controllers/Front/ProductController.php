<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    /* ═══════════════════════════════════════════
       لیست همه محصولات + فیلترها
       ═══════════════════════════════════════════ */
    public function index(Request $request)
    {
        /* ─── بررسی وجود ستون‌های اختیاری ─── */
        $hasViews     = Schema::hasColumn('products', 'views');
        $hasSoldCount = Schema::hasColumn('products', 'sold_count');

        /* ─── کوئری پایه ─── */
        $query = Product::query()
            ->active()
            ->withRatingStats()
            ->with(['images', 'category']);

        /* ─── فیلتر دسته (slug) ─── */
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();

            if ($category) {
                // شامل زیردسته‌های مستقیم
                $ids = Category::where('id', $category->id)
                    ->orWhere('parent_id', $category->id)
                    ->pluck('id')
                    ->toArray();

                $query->whereIn('category_id', $ids);
            }
        }

        /* ─── فیلتر قیمت ─── */
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->max_price);
        }

        /* ─── مرتب‌سازی (منطبق با ویو) ─── */
        switch ($request->get('sort')) {
            case 'cheapest':
                $query->orderBy('price', 'asc');
                break;

            case 'expensive':
                $query->orderByDesc('price');
                break;

            case 'popular':
                $hasViews
                    ? $query->orderByDesc('views')
                    : $query->latest();
                break;

            case 'best_selling':
                $hasSoldCount
                    ? $query->orderByDesc('sold_count')
                    : $query->latest();
                break;

            case 'latest':
            default:
                $query->latest();
        }

        /* ─── صفحه‌بندی ─── */
        $products = $query->paginate(16)->withQueryString();

        /* ─── داده‌های کمکی برای فیلتر ─── */
        $categories = Category::active()
            ->whereNull('parent_id')
            ->orderBy('order')
            ->orderBy('title')
            ->get(['id', 'slug', 'title', 'name']);

        return view('front.products.index', compact('products', 'categories'));
    }

    /* ═══════════════════════════════════════════
       صفحه محصول
       ═══════════════════════════════════════════ */
    public function show($slug)
    {
        $cacheKey = 'product_page_v2_' . $slug;

        $data = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($slug) {

            $product = Product::active()
                ->where('slug', $slug)
                ->withRatingStats()
                ->with([
                    'category.parent',
                    'images',
                    'keyFeatures',
                    'specGroups.items',        // ← نام درست رابطه

                    // فقط کامنت‌های تأییدشده و ریشه
                    'comments' => function ($query) {
                        $query->approved()
                              ->root()
                              ->with([
                                  'user',
                                  'approvedReplies.user',
                              ])
                              ->latest();
                    },
                ])
                ->firstOrFail();

            /* ─── آمار کامنت‌ها (از relation لود‌شده) ─── */
            $approvedComments = $product->comments;
            $commentsCount    = $approvedComments->count();
            $averageRating    = $approvedComments
                ->whereNotNull('rating')
                ->avg('rating');

            /* ─── محصولات مرتبط ─── */
            $relatedProducts = Product::active()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->withRatingStats()
                ->with(['images', 'category'])
                ->inRandomOrder()
                ->limit(8)
                ->get();

            /* ─── Breadcrumbs ─── */
            $breadcrumbs = $this->buildBreadcrumb($product);

            return [
                'product'         => $product,
                'relatedProducts' => $relatedProducts,
                'breadcrumbs'     => $breadcrumbs,
                'commentsCount'   => $commentsCount,
                'averageRating'   => $averageRating !== null
                                        ? round((float) $averageRating, 1)
                                        : null,
            ];
        });

        return view('front.products.show', $data);
    }

    /* ═══════════════════════════════════════════
       Breadcrumb
       ═══════════════════════════════════════════ */
    private function buildBreadcrumb(Product $product)
    {
        $breadcrumbs = collect();
        $category = $product->category;

        while ($category) {
            $breadcrumbs->prepend($category);
            $category = $category->parent;
        }

        return $breadcrumbs;
    }
}
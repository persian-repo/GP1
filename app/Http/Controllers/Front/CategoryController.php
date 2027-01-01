<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoryController extends Controller
{
    /* ═══════════════════════════════════════════
       لیست دسته‌های ریشه
       ═══════════════════════════════════════════ */
    public function index()
    {
        $cacheKey = 'categories_index';

        $data = Cache::remember($cacheKey, now()->addHour(), function () {
            $rootCategories = Category::active()
                ->whereNull('parent_id')
                ->orderBy('order')
                ->orderBy('title')
                ->get();

            $rootCategories->load(['children' => function ($q) {
                $q->active()->orderBy('order')->orderBy('title');
            }]);

            return ['rootCategories' => $rootCategories];
        });

        return view('front.categories.index', $data);
    }

    /* ═══════════════════════════════════════════
       نمایش یک دسته
       ═══════════════════════════════════════════ */
    public function show(Request $request, $slug)
    {
        $category = Category::active()
            ->where('slug', $slug)
            ->firstOrFail();

        // زیردسته‌های مستقیم
        $categoryIds = Category::where('id', $category->id)
            ->orWhere('parent_id', $category->id)
            ->pluck('id')
            ->toArray();

        // کش بر اساس URL کامل (شامل فیلترها و page)
        $cacheKey = 'category_data_' . $slug . '_' . md5($request->fullUrl());

        $data = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($request, $category, $categoryIds) {

            /* ─── بررسی وجود ستون‌های اختیاری ─── */
            $hasViews     = Schema::hasColumn('products', 'views');
            $hasSoldCount = Schema::hasColumn('products', 'sold_count');

            /* ─── کوئری محصولات ─── */
            $productsQuery = Product::query()
                ->withRatingStats()                        
                ->whereIn('category_id', $categoryIds)
                ->where('is_active', true)
                ->with([
                    'images',
                    'category',
                    'specGroups.items',
                ]);

            /* ─── فیلتر قیمت ─── */
            if ($request->filled('min_price')) {
                $productsQuery->where('price', '>=', (int) $request->min_price);
            }
            if ($request->filled('max_price')) {
                $productsQuery->where('price', '<=', (int) $request->max_price);
            }

            /* ─── فقط موجود ─── */
            if ($request->boolean('in_stock')) {
                $productsQuery->where('stock', '>', 0);
            }

            /* ─── فیلتر مشخصات فنی (در صورت توسعه آینده) ─── */
            if ($request->has('spec')) {
                foreach ((array) $request->spec as $title => $value) {
                    $productsQuery->whereHas('specGroups.items', function ($q) use ($title, $value) {
                        $q->where('title', $title)->where('value', $value);
                    });
                }
            }

            /* ─── مرتب‌سازی (با fallback ایمن) ─── */
            switch ($request->get('sort')) {
                case 'price_asc':
                    $productsQuery->orderBy('price', 'asc');
                    break;

                case 'price_desc':
                    $productsQuery->orderByDesc('price');
                    break;

                case 'popular':
                    $hasViews
                        ? $productsQuery->orderByDesc('views')
                        : $productsQuery->latest();
                    break;

                case 'best_selling':
                    $hasSoldCount
                        ? $productsQuery->orderByDesc('sold_count')
                        : $productsQuery->latest();
                    break;

                default:
                    $productsQuery->latest();
            }

            /* ─── بازه قیمت برای UI (بدون اعمال فیلترهای قیمت) ─── */
            $priceRange = Product::whereIn('category_id', $categoryIds)
                ->where('is_active', true)
                ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
                ->first();

            /* ─── صفحه‌بندی ─── */
            $products = $productsQuery->paginate(16)->withQueryString();

            /* ─── Breadcrumbs ─── */
            $breadcrumbs = collect();
            $parent = $category->parent;
            while ($parent) {
                $breadcrumbs->prepend($parent);
                $parent = $parent->parent;
            }

            return compact('category', 'products', 'priceRange', 'breadcrumbs');
        });

        return view('front.categories.show', $data);
    }
}
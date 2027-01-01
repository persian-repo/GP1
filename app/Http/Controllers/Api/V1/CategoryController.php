<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CategoryResource;
use App\Http\Resources\V1\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CategoryController extends Controller
{
    /** لیست دسته‌های ریشه + زیردسته‌ها */
    public function index(): JsonResponse
    {
        $roots = Category::active()
            ->whereNull('parent_id')
            ->orderBy('order')
            ->orderBy('title')
            ->get();

        $roots->load(['children' => function ($q) {
            $q->active()->orderBy('order')->orderBy('title');
        }]);

        return response()->json([
            'success' => true,
            'data'    => CategoryResource::collection($roots)->resolve(),
        ]);
    }

    /** صفحه دسته: محصولات + فیلترها + بریدکرامب */
    public function show(Request $request, string $slug): JsonResponse
    {
        $category = Category::active()->where('slug', $slug)->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'دسته‌بندی یافت نشد.',
            ], 404);
        }

        $categoryIds = Category::where('id', $category->id)
            ->orWhere('parent_id', $category->id)
            ->pluck('id')
            ->toArray();

        $hasViews     = Schema::hasColumn('products', 'views');
        $hasSoldCount = Schema::hasColumn('products', 'sold_count');

        $query = Product::query()
            ->withRatingStats()
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->with(['images', 'category']);

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->max_price);
        }
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        switch ($request->get('sort')) {
            case 'price_asc':  $query->orderBy('price', 'asc'); break;
            case 'price_desc': $query->orderByDesc('price'); break;
            case 'popular':
                $hasViews ? $query->orderByDesc('views') : $query->latest();
                break;
            case 'best_selling':
                $hasSoldCount ? $query->orderByDesc('sold_count') : $query->latest();
                break;
            default: $query->latest();
        }

        $products = $query->paginate(16);

        $priceRange = Product::whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        /* Breadcrumbs */
        $breadcrumbs = collect();
        $parent = $category->parent;
        while ($parent) {
            $breadcrumbs->prepend($parent);
            $parent = $parent->parent;
        }

        $children = $category->children()
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('title')
            ->get();

        return response()->json([
            'success'     => true,
            'category'    => new CategoryResource($category),
            'children'    => CategoryResource::collection($children)->resolve(),
            'breadcrumbs' => CategoryResource::collection($breadcrumbs)->resolve(),
            'data'        => ProductResource::collection($products->items())->resolve(),
            'pagination'  => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
                'has_more'     => $products->hasMorePages(),
            ],
            'filters'     => [
                'price_range' => [
                    'min' => (int) ($priceRange->min_price ?? 0),
                    'max' => (int) ($priceRange->max_price ?? 0),
                ],
            ],
        ]);
    }
}
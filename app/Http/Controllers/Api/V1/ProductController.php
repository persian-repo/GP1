<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CategoryResource;
use App\Http\Resources\V1\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $hasViews     = Schema::hasColumn('products', 'views');
        $hasSoldCount = Schema::hasColumn('products', 'sold_count');

        $query = Product::query()
            ->active()
            ->withRatingStats()
            ->with(['images', 'category']);

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $ids = Category::where('id', $category->id)
                    ->orWhere('parent_id', $category->id)
                    ->pluck('id')->toArray();
                $query->whereIn('category_id', $ids);
            }
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->max_price);
        }

        switch ($request->get('sort')) {
            case 'cheapest':  $query->orderBy('price', 'asc'); break;
            case 'expensive': $query->orderByDesc('price'); break;
            case 'popular':
                $hasViews ? $query->orderByDesc('views') : $query->latest();
                break;
            case 'best_selling':
                $hasSoldCount ? $query->orderByDesc('sold_count') : $query->latest();
                break;
            case 'latest':
            default: $query->latest();
        }

        $products = $query->paginate(16);

        return response()->json([
            'success'    => true,
            'data'       => ProductResource::collection($products->items())->resolve(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
                'has_more'     => $products->hasMorePages(),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $cacheKey = 'api_product_page_v2_' . $slug;

        $data = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($slug) {
            $product = Product::active()
                ->where('slug', $slug)
                ->withRatingStats()
                ->with([
                    'category.parent',
                    'images',
                    'keyFeatures',
                    'specGroups.items',
                    'comments' => function ($query) {
                        $query->approved()
                            ->root()
                            ->with(['user', 'approvedReplies.user'])
                            ->latest();
                    },
                ])
                ->firstOrFail();

            $approvedComments = $product->comments;
            $commentsCount    = $approvedComments->count();
            $averageRating    = $approvedComments->whereNotNull('rating')->avg('rating');

            $relatedProducts = Product::active()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->withRatingStats()
                ->with(['images', 'category'])
                ->inRandomOrder()
                ->limit(8)
                ->get();

            return [
                'product'         => $product,
                'relatedProducts' => $relatedProducts,
                'breadcrumbs'     => $this->buildBreadcrumb($product),
                'commentsCount'   => $commentsCount,
                'averageRating'   => $averageRating !== null ? round((float) $averageRating, 1) : null,
            ];
        });

        return response()->json([
            'success'         => true,
            'data'            => new ProductResource($data['product']),
            'related'         => ProductResource::collection($data['relatedProducts'])->resolve(),
            'breadcrumbs'     => CategoryResource::collection($data['breadcrumbs'])->resolve(),
            'comments_count'  => $data['commentsCount'],
            'average_rating'  => $data['averageRating'],
        ]);
    }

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
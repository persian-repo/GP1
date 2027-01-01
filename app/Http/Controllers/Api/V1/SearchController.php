<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q'));

        if ($q === '') {
            return response()->json([
                'success' => true,
                'data'    => [],
                'message' => 'عبارت جستجو خالی است.',
            ]);
        }

        $query = Product::query()
            ->active()
            ->with(['images', 'category'])
            ->where(function ($builder) use ($q) {
                $builder->where('title', 'LIKE', "%{$q}%")
                    ->orWhere('sku', 'LIKE', "%{$q}%");
            });

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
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
            case 'price_asc':  $query->orderBy('price'); break;
            case 'price_desc': $query->orderByDesc('price'); break;
            case 'popular':    $query->orderByDesc('views'); break;
            case 'latest':
            default:           $query->latest();
        }

        $products = $query->paginate(16);

        $priceRange = Product::active()
            ->select(
                DB::raw('MIN(price) as min_price'),
                DB::raw('MAX(price) as max_price')
            )
            ->first();

        $categories = Category::active()->orderBy('order')->get(['id', 'slug', 'title']);

        return response()->json([
            'success'    => true,
            'query'      => $q,
            'data'       => ProductResource::collection($products->items())->resolve(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
                'has_more'     => $products->hasMorePages(),
            ],
            'filters'    => [
                'price_range' => [
                    'min' => (int) ($priceRange->min_price ?? 0),
                    'max' => (int) ($priceRange->max_price ?? 0),
                ],
                'categories'  => $categories,
            ],
        ]);
    }
}
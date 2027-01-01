<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q'));

        if (!$q) {
            return redirect()->route('home');
        }

        $cacheKey = 'search_' . md5($request->fullUrl());

        $data = Cache::remember($cacheKey, 30, function () use ($request, $q) {

            $query = Product::query()
                ->active()
                ->with(['images', 'category'])
                ->where(function ($builder) use ($q) {

                    $builder->where('title', 'LIKE', "%{$q}%")
                        ->orWhere('sku', 'LIKE', "%{$q}%");
                });

            /*
            |--------------------------------------------------------------------------
            | Category Filter
            |--------------------------------------------------------------------------
            */

            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            /*
            |--------------------------------------------------------------------------
            | Price Filter
            |--------------------------------------------------------------------------
            */

            if ($request->filled('min_price')) {
                $query->where('price', '>=', (int) $request->min_price);
            }

            if ($request->filled('max_price')) {
                $query->where('price', '<=', (int) $request->max_price);
            }

            /*
            |--------------------------------------------------------------------------
            | In Stock
            |--------------------------------------------------------------------------
            */

            if ($request->boolean('in_stock')) {
                $query->where('stock', '>', 0);
            }

            /*
            |--------------------------------------------------------------------------
            | Sorting
            |--------------------------------------------------------------------------
            */

            switch ($request->get('sort')) {

                case 'price_asc':
                    $query->orderBy('price');
                    break;

                case 'price_desc':
                    $query->orderByDesc('price');
                    break;

                case 'popular':
                    $query->orderByDesc('views');
                    break;

                case 'latest':
                default:
                    $query->latest();
            }

            /*
            |--------------------------------------------------------------------------
            | Price Range
            |--------------------------------------------------------------------------
            */

            $priceRange = Product::active()
                ->select(
                    DB::raw('MIN(price) as min_price'),
                    DB::raw('MAX(price) as max_price')
                )
                ->first();

            /*
            |--------------------------------------------------------------------------
            | Categories (for filter sidebar)
            |--------------------------------------------------------------------------
            */

            $categories = Category::active()
                ->orderBy('order')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Pagination
            |--------------------------------------------------------------------------
            */

            $products = $query
                ->paginate(16)
                ->withQueryString();

            return [
                'products' => $products,
                'categories' => $categories,
                'priceRange' => $priceRange,
                'q' => $q,
            ];
        });

        return view('front.search.index', $data);
    }
}

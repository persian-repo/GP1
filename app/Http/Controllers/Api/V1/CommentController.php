<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CommentResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class CommentController extends Controller
{
    public function storeProduct(Request $request, $productId): JsonResponse
    {
        $key = 'comment:' . ($request->ip() ?? 'anon') . ':' . $productId;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'message' => "لطفاً {$seconds} ثانیه دیگر تلاش کنید.",
            ], 429);
        }

        RateLimiter::hit($key, 60);

        $product = Product::findOrFail($productId);

        $data = $request->validate([
            'name'      => ['nullable', 'string', 'max:255'],
            'email'     => ['nullable', 'email', 'max:255'],
            'message'   => ['required', 'string', 'min:3', 'max:2000'],
            'rating'    => ['required', 'integer', 'min:1', 'max:5'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ], [
            'message.required' => 'متن نظر الزامی است.',
            'message.min'      => 'متن نظر باید حداقل ۳ کاراکتر باشد.',
            'rating.required'  => 'لطفاً به این محصول امتیاز دهید.',
            'rating.min'       => 'امتیاز باید بین ۱ تا ۵ باشد.',
            'rating.max'       => 'امتیاز باید بین ۱ تا ۵ باشد.',
        ]);

        if ($request->user()) {
            $data['user_id'] = $request->user()->id;
            unset($data['name'], $data['email']);
        }

        $data['approved'] = false;

        $comment = $product->comments()->create($data);

        Cache::forget('product_page_v2_' . $product->slug);

        return response()->json([
            'success' => true,
            'message' => 'نظر شما ثبت شد و پس از بررسی نمایش داده می‌شود.',
            'data'    => new CommentResource($comment),
        ], 201);
    }
}
<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class CommentController extends Controller
{
    public function storeProduct(Request $request, $productId)

    {
        $key = 'comment:' . ($request->ip() ?? 'anon') . ':' . $productId;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->with('error', "لطفاً {$seconds} ثانیه دیگر تلاش کنید.");
        }

        RateLimiter::hit($key, 60);  // ۳ نظر در دقیقه
        $product = Product::findOrFail($productId);

        $data = $request->validate([
            'name'      => ['nullable', 'string', 'max:255'],
            'email'     => ['nullable', 'email', 'max:255'],
            'message'   => ['required', 'string', 'min:3', 'max:2000'],
            'rating'    => ['required', 'integer', 'min:1', 'max:5'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ], [
            'message.required'   => 'متن نظر الزامی است.',
            'message.min'        => 'متن نظر باید حداقل ۳ کاراکتر باشد.',
            'message.max'        => 'متن نظر نباید بیش از ۲۰۰۰ کاراکتر باشد.',
            'rating.required'    => 'لطفاً به این محصول امتیاز دهید.',
            'rating.integer'     => 'امتیاز باید عدد باشد.',
            'rating.min'         => 'امتیاز باید بین ۱ تا ۵ باشد.',
            'rating.max'         => 'امتیاز باید بین ۱ تا ۵ باشد.',
            'email.email'        => 'ایمیل وارد شده معتبر نیست.',
            'parent_id.exists'   => 'نظر والد یافت نشد.',
        ]);

        // اگر کاربر لاگین است، نام و ایمیل از حساب خودش استفاده شود
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
            unset($data['name'], $data['email']); // جلوگیری از جعل هویت
        }

        // نظر جدید تا زمان تأیید ادمین نمایش داده نمی‌شود
        $data['approved'] = false;

        $product->comments()->create($data);

        // پاک کردن کش صفحه محصول تا نظرات جدید (پس از تأیید) نمایش داده شوند
        Cache::forget('product_page_v2_' . $product->slug);

        return back()->with('success', 'نظر شما ثبت شد و پس از بررسی نمایش داده می‌شود.');
    }
}
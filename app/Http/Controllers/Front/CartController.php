<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Cart\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private CartService $cart
    ) {}

    public function index()
    {
        $items = $this->cart->items();
        $total = $this->cart->total();

        return view('front.cart.index', compact('items', 'total'));
    }

    /* ═══════════════════════════════════════════
       افزودن به سبد
       ═══════════════════════════════════════════ */
    public function add(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->get('qty', 1));

        // محاسبه مقدار فعلی این محصول در سبد (برای چک تجمعی)
        $existingQty = 0;
        foreach ($this->cart->items() as $item) {
            if (($item['product_id'] ?? null) === $product->id) {
                $existingQty = (int) ($item['qty'] ?? 0);
                break;
            }
        }

        $totalQty = $existingQty + $qty;

        if (!$product->hasStock($totalQty)) {
            $message = $product->stock <= 0
                ? 'این محصول موجود نیست.'
                : "تنها {$product->stock} عدد از این محصول موجود است."
                  . ($existingQty > 0 ? " (شما {$existingQty} عدد در سبد دارید.)" : '');

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $this->cart->add($product, $qty);

        if ($request->expectsJson()) {
            return response()->json([
                'message'    => 'محصول به سبد اضافه شد.',
                'cart_count' => $this->cart->count(),
                'cart_total' => $this->cart->total(),
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'محصول به سبد خرید اضافه شد.');
    }

    /* ═══════════════════════════════════════════
       به‌روزرسانی تعداد
       ═══════════════════════════════════════════ */
    public function update(Request $request, int $productId)
    {
        $qty = (int) $request->input('qty', 0);

        // اگر qty صفر یا منفی بود → حذف
        if ($qty <= 0) {
            $this->cart->remove($productId);

            return response()->json([
                'message'    => 'محصول از سبد حذف شد.',
                'cart_total' => $this->cart->total(),
                'cart_count' => $this->cart->count(),
                'removed'    => true,
            ]);
        }

        // محصول باید وجود داشته باشد
        $product = Product::find($productId);
        if (!$product) {
            return response()->json(
                ['message' => 'محصول یافت نشد.'],
                404
            );
        }

        // چک موجودی
        if (!$product->hasStock($qty)) {
            return response()->json([
                'message' => "تنها {$product->stock} عدد از این محصول موجود است.",
                'stock'   => (int) $product->stock,
            ], 422);
        }

        $this->cart->update($productId, $qty);

        return response()->json([
            'message'    => 'سبد به‌روزرسانی شد.',
            'cart_total' => $this->cart->total(),
            'cart_count' => $this->cart->count(),
        ]);
    }

    /* ═══════════════════════════════════════════
       حذف از سبد
       ═══════════════════════════════════════════ */
    public function remove(int $productId)
    {
        $this->cart->remove($productId);

        return response()->json([
            'message'    => 'محصول از سبد حذف شد.',
            'cart_total' => $this->cart->total(),
            'cart_count' => $this->cart->count(),
        ]);
    }

    /* ═══════════════════════════════════════════
       خالی کردن سبد
       ═══════════════════════════════════════════ */
    public function clear()
    {
        $this->cart->clear();

        return redirect()
            ->route('cart.index')
            ->with('success', 'سبد خرید خالی شد.');
    }
}
<?php

namespace App\Services\Cart;

use App\Models\Product;

class CartService
{
    const SESSION_KEY = 'cart';

    public function items(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    public function add(Product $product, int $qty = 1): void
    {
        $cart = $this->items();

        if (!$product->is_available) {
            return;
        }

        $id = $product->id;

        if (isset($cart[$id])) {

            $cart[$id]['qty'] += $qty;

        } else {

            $cart[$id] = [
                'product_id' => $product->id,
                'title' => $product->title,
                'slug' => $product->slug,
                'price' => $product->price,
                'image' => $product->thumbnail_url,
                'url' => $product->url,
                'qty' => $qty,
            ];
        }

        if ($cart[$id]['qty'] > $product->stock) {
            $cart[$id]['qty'] = $product->stock;
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function update(int $productId, int $qty): void
    {
        $cart = $this->items();

        if (!isset($cart[$productId])) {
            return;
        }

        $product = Product::find($productId);

        if (!$product) {
            unset($cart[$productId]);
            session()->put(self::SESSION_KEY, $cart);
            return;
        }

        if ($qty <= 0) {

            unset($cart[$productId]);

        } else {

            $cart[$productId]['qty'] = min($qty, $product->stock);

        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->items();

        unset($cart[$productId]);

        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function total(): int
    {
        return collect($this->items())
            ->sum(fn ($item) => $item['price'] * $item['qty']);
    }

    public function count(): int
    {
        return collect($this->items())->sum('qty');
    }
}

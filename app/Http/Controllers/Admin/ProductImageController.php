<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:4096'],
            'alt' => ['nullable', 'string', 'max:255'],
            'is_main' => ['nullable', 'boolean'],
        ]);

        $path = $request->file('image')->store('products', 'public');

        // اگر تصویر اصلی انتخاب شده، بقیه را unset کن
        if ($request->boolean('is_main')) {
            $product->images()->update(['is_main' => false]);
        }

        $product->images()->create([
            'image' => basename($path),
            'alt' => $validated['alt'] ?? null,
            'is_main' => $request->boolean('is_main'),
            'order' => $product->images()->max('order') + 1,
        ]);

        return back()->with('success', 'تصویر با موفقیت اضافه شد.');
    }

    public function update(Request $request, Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        $validated = $request->validate([
            'alt' => ['nullable', 'string', 'max:255'],
            'is_main' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_main')) {
            $product->images()->update(['is_main' => false]);
        }

        $image->update([
            'alt' => $validated['alt'] ?? null,
            'is_main' => $request->boolean('is_main'),
        ]);

        return back()->with('success', 'تصویر بروزرسانی شد.');
    }

    public function destroy(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        Storage::disk('public')->delete('products/' . $image->image);

        $image->delete();

        return back()->with('success', 'تصویر حذف شد.');
    }

    public function setMain(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        $product->images()->update(['is_main' => false]);

        $image->update(['is_main' => true]);

        return back()->with('success', 'تصویر اصلی تنظیم شد.');
    }

    public function reorder(Request $request, Product $product)
    {
        $validated = $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['exists:product_images,id'],
        ]);

        foreach ($validated['images'] as $index => $id) {
            ProductImage::where('id', $id)
                ->where('product_id', $product->id)
                ->update(['order' => $index + 1]);
        }

        return response()->json(['status' => 'ok']);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductKeyFeature;
use Illuminate\Http\Request;

class ProductKeyFeatureController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $product->keyFeatures()->create([
            'title' => $validated['title'],
            'order' => $product->keyFeatures()->max('order') + 1,
        ]);

        return back()->with('success', 'ویژگی اضافه شد.');
    }

    public function update(Request $request, Product $product, ProductKeyFeature $feature)
    {
        if ($feature->product_id !== $product->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $feature->update([
            'title' => $validated['title'],
        ]);

        return back()->with('success', 'ویژگی بروزرسانی شد.');
    }

    public function destroy(Product $product, ProductKeyFeature $feature)
    {
        if ($feature->product_id !== $product->id) {
            abort(404);
        }

        $feature->delete();

        return back()->with('success', 'ویژگی حذف شد.');
    }

    public function reorder(Request $request, Product $product)
    {
        $validated = $request->validate([
            'features' => ['required', 'array'],
            'features.*' => ['exists:product_key_features,id'],
        ]);

        foreach ($validated['features'] as $index => $id) {
            ProductKeyFeature::where('id', $id)
                ->where('product_id', $product->id)
                ->update(['order' => $index + 1]);
        }

        return response()->json(['status' => 'ok']);
    }
}

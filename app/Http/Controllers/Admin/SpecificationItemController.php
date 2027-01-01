<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SpecificationGroup;
use App\Models\SpecificationItem;
use Illuminate\Http\Request;

class SpecificationItemController extends Controller
{
    public function store(Request $request, Product $product, SpecificationGroup $group)
    {
        if ($group->product_id !== $product->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'value' => ['nullable', 'string', 'max:1000'],
        ]);

        $group->items()->create([
            'title' => $validated['title'],
            'value' => $validated['value'] ?? null,
            'order' => ((int) $group->items()->max('order')) + 1,
        ]);

        return back()->with('success', 'آیتم مشخصات اضافه شد.');
    }

    public function update(Request $request, Product $product, SpecificationGroup $group, SpecificationItem $item)
    {
        if ($group->product_id !== $product->id || $item->specification_group_id !== $group->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'value' => ['nullable', 'string', 'max:1000'],
        ]);

        $item->update([
            'title' => $validated['title'],
            'value' => $validated['value'] ?? null,
        ]);

        return back()->with('success', 'آیتم مشخصات بروزرسانی شد.');
    }

    public function destroy(Product $product, SpecificationGroup $group, SpecificationItem $item)
    {
        if ($group->product_id !== $product->id || $item->specification_group_id !== $group->id) {
            abort(404);
        }

        $item->delete();

        return back()->with('success', 'آیتم مشخصات حذف شد.');
    }

    public function reorder(Request $request, Product $product, SpecificationGroup $group)
    {
        if ($group->product_id !== $product->id) {
            abort(404);
        }

        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['integer', 'exists:specification_items,id'],
        ]);

        foreach ($validated['items'] as $index => $itemId) {
            SpecificationItem::query()
                ->where('id', $itemId)
                ->where('specification_group_id', $group->id)
                ->update(['order' => $index + 1]);
        }

        return response()->json(['status' => 'ok']);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SpecificationGroup;
use Illuminate\Http\Request;

class SpecificationGroupController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $product->specGroups()->create([
            'title' => $validated['title'],
            'order' => ((int) $product->specGroups()->max('order')) + 1,
        ]);

        return back()->with('success', 'گروه مشخصات ایجاد شد.');
    }

    public function update(Request $request, Product $product, SpecificationGroup $group)
    {
        if ($group->product_id !== $product->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $group->update([
            'title' => $validated['title'],
        ]);

        return back()->with('success', 'گروه مشخصات بروزرسانی شد.');
    }

    public function destroy(Product $product, SpecificationGroup $group)
    {
        if ($group->product_id !== $product->id) {
            abort(404);
        }

        // اگر FK cascade نداری، اول آیتم‌ها حذف شوند
        $group->items()->delete();
        $group->delete();

        return back()->with('success', 'گروه مشخصات حذف شد.');
    }

    public function reorder(Request $request, Product $product)
    {
        $validated = $request->validate([
            'groups' => ['required', 'array'],
            'groups.*' => ['integer', 'exists:specification_groups,id'],
        ]);

        foreach ($validated['groups'] as $index => $groupId) {
            SpecificationGroup::query()
                ->where('id', $groupId)
                ->where('product_id', $product->id)
                ->update(['order' => $index + 1]);
        }

        return response()->json(['status' => 'ok']);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = PostCategory::with(['parent', 'children']);

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%$search%");
        }

        $categories = $query->orderBy('name')->paginate(20);

        return view('admin.post-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.post-categories.create', [
            'parents' => PostCategory::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:post_categories'],
            'parent_id' => ['nullable', 'exists:post_categories,id'],
        ]);

        PostCategory::create($validated);

        return redirect()
            ->route('admin.post-categories.index')
            ->with('success', 'دسته‌بندی ایجاد شد.');
    }

    public function edit(PostCategory $postCategory)
    {
        return view('admin.post-categories.edit', [
            'postCategory' => $postCategory,
            'parents' => PostCategory::where('id', '!=', $postCategory->id)->get()
        ]);
    }

    public function update(Request $request, PostCategory $postCategory)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('post_categories')->ignore($postCategory->id)
            ],
            'parent_id' => ['nullable', 'exists:post_categories,id'],
        ]);

        // جلوگیری از parent شدن به خودش
        if ($request->parent_id == $postCategory->id) {
            return back()->withErrors([
                'parent_id' => 'یک دسته نمی‌تواند والد خودش باشد.'
            ]);
        }

        $postCategory->update($validated);

        return redirect()
            ->route('admin.post-categories.index')
            ->with('success', 'دسته‌بندی بروزرسانی شد.');
    }

    public function destroy(PostCategory $postCategory)
    {
        if ($postCategory->children()->exists()) {
            return back()->with('error', 'این دسته دارای زیر‌دسته است و قابل حذف نیست.');
        }

        if ($postCategory->posts()->exists()) {
            return back()->with('error', 'این دسته دارای پست است و قابل حذف نیست.');
        }

        $postCategory->delete();

        return redirect()
            ->route('admin.post-categories.index')
            ->with('success', 'دسته‌بندی حذف شد.');
    }
}

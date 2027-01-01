<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /* ═══════════════════════════════════════════
       Index — لیست + فرم‌های درجا
       ═══════════════════════════════════════════ */
    public function index(Request $request)
    {
        $query = Category::query()
            ->with('parent')
            ->withCount('products');

        if ($search = $request->get('search')) {
            $query->where(fn($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
            );
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('parent_id')) {
            $request->parent_id === 'root'
                ? $query->whereNull('parent_id')
                : $query->where('parent_id', $request->parent_id);
        }

        $categories = $query->orderBy('order')->orderBy('title')->get();

        $parents = Category::whereNull('parent_id')
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('admin.categories.index', compact('categories', 'parents'));
    }

    /* ═══════════════════════════════════════════
       create / show / edit — همه به index
       ═══════════════════════════════════════════ */
    public function create()
    {
        return $this->redirectToIndex(null, ['new' => 1]);
    }

    public function show(Category $category)
    {
        // مستقیم به index — بدون واسطه edit()
        return $this->redirectToIndex($category);
    }

    public function edit(Category $category)
    {
        return $this->redirectToIndex($category);
    }

    /* ═══════════════════════════════════════════
    Store — با پاسخ JSON برای AJAX
    ═══════════════════════════════════════════ */
    public function store(Request $request)
    {
        $data = $this->prepareData($request);
        $category = Category::create($data);

        if ($request->expectsJson()) {
            $category->load('parent')->loadCount('products');

            return response()->json([
                'success'  => true,
                'message'  => 'دسته‌بندی ایجاد شد.',
                'id'       => $category->id,
                'html'     => view('admin.categories._row', ['category' => $category])->render(),
            ]);
        }

        return $this->redirectToIndex($category)->with('success', 'دسته‌بندی ایجاد شد.');
    }

    /* ═══════════════════════════════════════════
    Update — با پاسخ JSON
    ═══════════════════════════════════════════ */
    public function update(Request $request, Category $category)
    {
        $data = $this->prepareData($request, $category);
        $category->update($data);

        if ($request->expectsJson()) {
            $category = $category->fresh(['parent']);
            $category->loadCount('products');

            return response()->json([
                'success'  => true,
                'message'  => 'دسته‌بندی بروزرسانی شد.',
                'id'       => $category->id,
                'html'     => view('admin.categories._row', ['category' => $category])->render(),
            ]);
        }

        return $this->redirectToIndex($category)->with('success', 'دسته‌بندی بروزرسانی شد.');
    }

    /* ═══════════════════════════════════════════
    Destroy — با پاسخ JSON
    ═══════════════════════════════════════════ */
    public function destroy(Request $request, Category $category)
    {
        if ($error = $this->deletionBlockReason($category)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $error], 422);
            }
            return back()->with('error', $error);
        }

        $this->deleteIconFile($category);
        $category->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'دسته‌بندی حذف شد.',
            ]);
        }

        return $this->redirectToIndex()->with('success', 'دسته‌بندی حذف شد.');
    }

    /* ═══════════════════════════════════════════
       Helpers — منطق مشترک
       ═══════════════════════════════════════════ */

    /**
     * اعتبارسنجی + آماده‌سازی داده برای create و update
     */
    private function prepareData(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->ignore($category?->id),
            ],

            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($category) {
                    if ($category && (int) $value === (int) $category->id) {
                        $fail('دسته‌بندی نمی‌تواند والد خودش باشد.');
                    }
                },
            ],

            'icon'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'remove_icon' => ['nullable', 'boolean'],
            'order'       => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        // slug خودکار
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);

        // boolean cast
        $data['is_active'] = $request->boolean('is_active');

        // آیکن — آپلود جدید / حذف / حفظ قبلی
        $data['icon'] = $this->resolveIcon($request, $category);

        // remove_icon ستون دیتابیس نیست
        unset($data['remove_icon']);

        return $data;
    }

    /**
     * تصمیم‌گیری درباره آیکن: آپلود جدید، حذف، یا حفظ قبلی
     */
    private function resolveIcon(Request $request, ?Category $category = null): ?string
    {
        // ۱. فایل جدید آپلود شده → جایگزین
        if ($request->hasFile('icon')) {
            if ($category?->icon) {
                $this->deleteIconFile($category);
            }
            return $request->file('icon')->store('categories', 'public');
        }

        // ۲. درخواست حذف صریح
        if ($request->boolean('remove_icon')) {
            if ($category?->icon) {
                $this->deleteIconFile($category);
            }
            return null;
        }

        // ۳. بدون تغییر → حفظ آیکن فعلی (یا null برای ایجاد جدید)
        return $category?->icon;
    }

    /**
     * حذف فایل آیکن از دیسک
     */
    private function deleteIconFile(Category $category): void
    {
        if ($category->icon) {
            Storage::disk('public')->delete($category->icon);
        }
    }

    /**
     * بررسی مجاز بودن حذف
     * @return string|null پیام خطا یا null اگر مجاز است
     */
    private function deletionBlockReason(Category $category): ?string
    {
        if ($category->products()->exists()) {
            return 'این دسته‌بندی محصول دارد و قابل حذف نیست.';
        }

        if ($category->children()->exists()) {
            return 'این دسته‌بندی زیرمجموعه دارد و قابل حذف نیست.';
        }

        return null;
    }

    /**
     * ریدایرکت یکدست به index
     * با expand برای باز شدن کارت پس از ذخیره
     */
    private function redirectToIndex(?Category $category = null, array $extra = [])
    {
        $params = $extra;

        if ($category) {
            $params['expand'] = $category->id;
        }

        return redirect()->route('admin.categories.index', $params);
    }
}
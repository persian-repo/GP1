<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /* ═══════════════════════════════════════════
       Index
       ═══════════════════════════════════════════ */
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['category'])
            ->withCount([
                'images',
                'comments',
                'orderItems',
            ]);

        /* ─── Search ─── */
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        /* ─── Category Filter ─── */
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        /* ─── Active Filter ─── */
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        /* ─── Stock Filter ─── */
        if ($stockStatus = $request->get('stock_status')) {
            match ($stockStatus) {
                'in_stock'     => $query->where('stock', '>', 5),
                'low_stock'    => $query->whereBetween('stock', [1, 5]),
                'out_of_stock' => $query->where('stock', '<=', 0),
                default        => null,
            };
        }

        /* ─── Sorting ─── */
        $sort = $request->get('sort', 'latest');

        match ($sort) {
            'oldest'     => $query->oldest(),
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'stock_asc'  => $query->orderBy('stock'),
            'stock_desc' => $query->orderByDesc('stock'),
            default      => $query->latest(),
        };

        $products = $query
            ->paginate(20)
            ->withQueryString();

        $categories = Category::query()
            ->orderBy('title')
            ->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /* ═══════════════════════════════════════════
       Create
       ═══════════════════════════════════════════ */
    public function create()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    /* ═══════════════════════════════════════════
       Store — با resolveSlug + پشتیبانی AJAX
       ═══════════════════════════════════════════ */
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        // ─── Slug خودکار از عنوان اگر خالی بود ───
        $validated['slug'] = $this->resolveSlug(
            $validated['slug'] ?? null,
            $validated['title']
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['cost']      = $validated['cost'] ?? 0;

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $this->uploadThumbnail($request);
        }

        $product = Product::create($validated);

        if ($request->expectsJson()) {
            $product = $product->fresh(['category'])
                ->loadCount(['images', 'comments', 'orderItems']);

            return response()->json([
                'success'      => true,
                'message'      => 'محصول با موفقیت ایجاد شد.',
                'id'           => $product->id,
                'mobile_html'  => view('admin.products._row_mobile',  ['product' => $product])->render(),
                'desktop_html' => view('admin.products._row_desktop', ['product' => $product])->render(),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت ایجاد شد.');
    }

    /* ═══════════════════════════════════════════
       Show
       ═══════════════════════════════════════════ */
    public function show(Product $product)
    {
        $product->load([
            'category',
            'images',
            'keyFeatures',
            'specGroups.items',
        ]);

        $product->loadCount([
            'images',
            'comments',
            'orderItems',
        ]);

        return view('admin.products.show', compact('product'));
    }

    /* ═══════════════════════════════════════════
       Edit
       ═══════════════════════════════════════════ */
    public function edit(Product $product)
    {
        $product->load([
            'category',
            'images',
            'keyFeatures',
            'specGroups.items',
        ]);

        $categories = Category::query()
            ->where('is_active', true)
            ->orWhere('id', $product->category_id)
            ->orderBy('title')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /* ═══════════════════════════════════════════
       Update — با resolveSlug + پشتیبانی AJAX
       ═══════════════════════════════════════════ */
    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product);

        // ─── Slug خودکار از عنوان اگر خالی بود ───
        $validated['slug'] = $this->resolveSlug(
            $validated['slug'] ?? null,
            $validated['title'],
            $product->id
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['cost']      = $validated['cost'] ?? 0;

        if ($request->hasFile('thumbnail')) {
            $this->deleteThumbnail($product);
            $validated['thumbnail'] = $this->uploadThumbnail($request);
        }

        $product->update($validated);

        if ($request->expectsJson()) {
            $product = $product->fresh(['category'])
                ->loadCount(['images', 'comments', 'orderItems']);

            return response()->json([
                'success'      => true,
                'message'      => 'محصول با موفقیت بروزرسانی شد.',
                'id'           => $product->id,
                'mobile_html'  => view('admin.products._row_mobile',  ['product' => $product])->render(),
                'desktop_html' => view('admin.products._row_desktop', ['product' => $product])->render(),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت بروزرسانی شد.');
    }

    /* ═══════════════════════════════════════════
       Destroy — پشتیبانی AJAX
       ═══════════════════════════════════════════ */
    public function destroy(Request $request, Product $product)
    {
        /* ─── جلوگیری از حذف محصولات استفاده‌شده در سفارش‌ها ─── */
        if ($product->orderItems()->exists()) {
            $message = 'این محصول در سفارش‌ها استفاده شده و قابل حذف نیست. بهتر است آن را غیرفعال کنید.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->with('error', $message);
        }

        DB::transaction(function () use ($product) {
            /* ─── Detach Blog Relations ─── */
            $product->posts()->detach();

            /* ─── Delete Gallery Images ─── */
            foreach ($product->images as $image) {
                if ($image->image) {
                    Storage::disk('public')->delete('products/' . $image->image);
                }
            }
            $product->images()->delete();

            /* ─── Delete Key Features ─── */
            $product->keyFeatures()->delete();

            /* ─── Delete Spec Groups + Items ─── */
            $product->loadMissing('specGroups.items');

            foreach ($product->specGroups as $group) {
                $group->items()->delete();
            }
            $product->specGroups()->delete();

            /* ─── Delete Thumbnail ─── */
            $this->deleteThumbnail($product);

            /* ─── Delete Product ─── */
            $product->delete();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'محصول با موفقیت حذف شد.',
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت حذف شد.');
    }

    /* ═══════════════════════════════════════════
       Toggle Active — با HTML response
       ═══════════════════════════════════════════ */
    public function toggleActive(Product $product)
    {
        $product->update([
            'is_active' => ! $product->is_active,
        ]);

        $product = $product->fresh(['category'])
            ->loadCount(['images', 'comments', 'orderItems']);

        return response()->json([
            'success'      => true,
            'is_active'    => (bool) $product->is_active,
            'mobile_html'  => view('admin.products._row_mobile',  ['product' => $product])->render(),
            'desktop_html' => view('admin.products._row_desktop', ['product' => $product])->render(),
        ]);
    }

    /* ═══════════════════════════════════════════
       Quick Data — برای مودال ویرایش سریع
       ═══════════════════════════════════════════ */
    public function quickData(Product $product)
    {
        return response()->json([
            'id'            => $product->id,
            'title'         => $product->title,
            'slug'          => $product->slug,
            'sku'           => $product->sku,
            'category_id'   => $product->category_id,
            'price'         => $product->price,
            'cost'          => $product->cost,
            'stock'         => $product->stock,
            'is_active'     => (bool) $product->is_active,
            'thumbnail_url' => $product->thumbnail
                ? asset('storage/products/' . $product->thumbnail)
                : null,
            'description'   => $product->description,
        ]);
    }

    /* ═══════════════════════════════════════════
       Activate / Deactivate — حفظ برای سازگاری
       ═══════════════════════════════════════════ */
    public function activate(Product $product)
    {
        $product->update(['is_active' => true]);

        return back()->with('success', 'محصول فعال شد.');
    }

    public function deactivate(Product $product)
    {
        $product->update(['is_active' => false]);

        return back()->with('success', 'محصول غیرفعال شد.');
    }

    /* ═══════════════════════════════════════════
       Helpers
       ═══════════════════════════════════════════ */

    /**
     * ساخت slug یکتا از عنوان (اگر slug خالی بود)
     */
    private function resolveSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        // ۱. اگر slug خالی بود، از title بساز
        if (empty($slug)) {
            $slug = Str::slug($title);
        }

        // ۲. اگر title فارسی بود و Str::slug خالی برگرداند
        if (empty($slug)) {
            $slug = 'product-' . Str::lower(Str::random(8));
        }

        // ۳. یکتاسازی با شمارنده
        $base = $slug;
        $i    = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $productId = $product?->id;

        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            // ─── nullable: اگر خالی بود، resolveSlug از title می‌سازد ───
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($productId),
            ],

            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'sku')->ignore($productId),
            ],

            'price' => [
                'required',
                'integer',
                'min:0',
            ],

            'cost' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
        ]);
    }

    private function uploadThumbnail(Request $request): string
    {
        $path = $request->file('thumbnail')->store('products', 'public');

        return basename($path);
    }

    private function deleteThumbnail(Product $product): void
    {
        if (! $product->thumbnail) {
            return;
        }

        Storage::disk('public')->delete('products/' . $product->thumbnail);
    }
}
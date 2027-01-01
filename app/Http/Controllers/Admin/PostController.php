<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    /* ═══════════════════════════════════════════
       Index — لیست با فرم‌های درجا
       ═══════════════════════════════════════════ */
    public function index(Request $request)
    {
        $query = Post::query()
            ->with(['categories', 'tags', 'products', 'images', 'author'])
            ->latest();

        if ($search = $request->get('search')) {
            $query->where(fn($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
            );
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($categoryId = $request->get('category_id')) {
            $query->whereHas('categories', fn($q) => $q->where('id', $categoryId));
        }

        $posts      = $query->paginate(15)->withQueryString();
        $categories = PostCategory::orderBy('name')->get();
        $tags       = PostTag::orderBy('name')->get();
        $products   = Product::orderBy('title')->get(['id', 'title']);

        return view('admin.posts.index', compact('posts', 'categories', 'tags', 'products'));
    }

    /* ═══════════════════════════════════════════
       create / edit — redirect به index
       ═══════════════════════════════════════════ */
    public function create()
    {
        return redirect()->route('admin.posts.index', ['new' => 1]);
    }

    public function edit(Post $post)
    {
        return redirect()->route('admin.posts.index', ['expand' => $post->id]);
    }

    public function show(Post $post)
    {
        return redirect()->route('admin.posts.index', ['expand' => $post->id]);
    }

    /* ═══════════════════════════════════════════
       Store
       ═══════════════════════════════════════════ */
    public function store(Request $request)
    {
        $data = $this->validatePost($request);

        $post = DB::transaction(function () use ($data, $request) {
            $post = Post::create([
                'title'        => $data['title'],
                'slug'         => $this->resolveSlug($data),
                'excerpt'      => $data['excerpt'] ?? null,
                'content'      => $data['content'] ?? '',
                'status'       => $data['status'],
                'published_at' => $this->resolvePublishedAt($data),
                'is_featured'  => $request->boolean('is_featured'),
                'author_id'    => auth()->id(),
            ]);

            $this->handleThumbnail($post, $request);

            $post->categories()->sync($data['categories'] ?? []);
            $post->tags()->sync($data['tags'] ?? []);
            $post->products()->sync($data['products'] ?? []);

            return $post;
        });

        return redirect()
            ->route('admin.posts.index', ['expand' => $post->id])
            ->with('success', 'نوشته ایجاد شد.');
    }

    /* ═══════════════════════════════════════════
       Update
       ═══════════════════════════════════════════ */
    public function update(Request $request, Post $post)
    {
        $data = $this->validatePost($request, $post);

        DB::transaction(function () use ($data, $request, $post) {
            $post->update([
                'title'        => $data['title'],
                'slug'         => $this->resolveSlug($data, $post),
                'excerpt'      => $data['excerpt'] ?? null,
                'content'      => $data['content'] ?? '',
                'status'       => $data['status'],
                'published_at' => $this->resolvePublishedAt($data),
                'is_featured'  => $request->boolean('is_featured'),
            ]);

            $this->handleThumbnail($post, $request);

            $post->categories()->sync($data['categories'] ?? []);
            $post->tags()->sync($data['tags'] ?? []);
            $post->products()->sync($data['products'] ?? []);
        });

        return redirect()
            ->route('admin.posts.index', ['expand' => $post->id])
            ->with('success', 'نوشته بروزرسانی شد.');
    }

    /* ═══════════════════════════════════════════
       Destroy
       ═══════════════════════════════════════════ */
    public function destroy(Post $post)
    {
        DB::transaction(function () use ($post) {
            // حذف تصاویر گالری
            foreach ($post->images as $image) {
                if ($image->image && Storage::disk('public')->exists('posts/' . $image->image)) {
                    Storage::disk('public')->delete('posts/' . $image->image);
                }
            }

            // حذف thumbnail
            if ($post->thumbnail && Storage::disk('public')->exists('posts/' . $post->thumbnail)) {
                Storage::disk('public')->delete('posts/' . $post->thumbnail);
            }

            $post->categories()->detach();
            $post->tags()->detach();
            $post->products()->detach();
            $post->images()->delete();
            $post->delete();
        });

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'نوشته حذف شد.');
    }

    /* ═══════════════════════════════════════════
       Upload — تصویر برای ویرایشگر محتوا
       ═══════════════════════════════════════════ */
    public function uploadContentImage(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ], [
            'image.image' => 'فایل باید تصویر باشد.',
            'image.max'   => 'حجم تصویر نباید بیش از ۵ مگابایت باشد.',
        ]);

        $file = $request->file('image');
        $filename = 'post-' . Str::lower(Str::random(16)) . '.' . $file->extension();
        $file->storeAs('posts/content', $filename, 'public');

        return response()->json([
            'success' => true,
            'url'     => asset('storage/posts/content/' . $filename),
        ]);
    }

    /* ═══════════════════════════════════════════
       Helpers
       ═══════════════════════════════════════════ */
    private function validatePost(Request $request, ?Post $post = null): array
    {
        return $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'slug'         => [
                'nullable', 'string', 'max:255',
                Rule::unique('posts', 'slug')->ignore($post?->id),
            ],
            'excerpt'      => ['nullable', 'string', 'max:1000'],
            'content'      => ['nullable', 'string'],
            'status'       => ['required', 'in:draft,published,scheduled'],
            'published_at' => ['nullable', 'date'],
            'thumbnail'    => ['nullable', 'image', 'max:1024'],
            'categories'   => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:post_categories,id'],
            'tags'         => ['nullable', 'array'],
            'tags.*'       => ['integer', 'exists:post_tags,id'],
            'products'     => ['nullable', 'array'],
            'products.*'   => ['integer', 'exists:products,id'],
        ], [
            'title.required'    => 'عنوان نوشته الزامی است.',
            'slug.unique'       => 'این نامک قبلاً استفاده شده است.',
            'status.in'         => 'وضعیت نامعتبر است.',
            'thumbnail.max'     => 'حجم تصویر شاخص نباید بیش از ۱ مگابایت باشد.',
            'published_at.date' => 'تاریخ انتشار معتبر نیست.',
        ]);
    }

    private function resolveSlug(array $data, ?Post $ignore = null): string
    {
        $base = !empty($data['slug']) ? $data['slug'] : $data['title'];
        $slug = Str::slug($base);

        if (empty($slug)) {
            $slug = 'post-' . Str::lower(Str::random(8));
        }

        $original = $slug;
        $i = 1;

        while (true) {
            $query = Post::where('slug', $slug);
            if ($ignore) {
                $query->where('id', '!=', $ignore->id);
            }
            if (!$query->exists()) {
                break;
            }
            $slug = $original . '-' . $i++;
        }

        return $slug;
    }

    private function resolvePublishedAt(array $data): ?string
    {
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            return now();
        }
        return $data['published_at'] ?? null;
    }

    private function handleThumbnail(Post $post, Request $request): void
    {
        if (!$request->hasFile('thumbnail')) {
            return;
        }

        // حذف تصویر قبلی
        if ($post->thumbnail && Storage::disk('public')->exists('posts/' . $post->thumbnail)) {
            Storage::disk('public')->delete('posts/' . $post->thumbnail);
        }

        $path = $request->file('thumbnail')->store('posts', 'public');
        $post->update(['thumbnail' => basename($path)]);
    }
}
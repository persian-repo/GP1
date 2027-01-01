<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $query = Comment::query()
            ->with([
                'user',
                'parent',
                'commentable',
            ])
            ->withCount('replies')
            ->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('approved')) {
            $query->where('approved', $request->boolean('approved'));
        }

        if ($request->filled('is_admin')) {
            $query->where('is_admin', $request->boolean('is_admin'));
        }

        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->rating);
        }

        if ($request->filled('type')) {
            if ($request->type === 'product') {
                $query->where('commentable_type', Product::class);
            }

            if ($request->type === 'post') {
                $query->where('commentable_type', Post::class);
            }
        }

        if ($request->filled('parent')) {
            if ($request->parent === 'root') {
                $query->whereNull('parent_id');
            }

            if ($request->parent === 'reply') {
                $query->whereNotNull('parent_id');
            }
        }

        $comments = $query
            ->paginate(20)
            ->withQueryString();

        return view('admin.comments.index', compact('comments'));
    }

    public function create()
    {
        $comment = new Comment([
            'approved' => true,
            'is_admin' => true,
        ]);

        $products = Product::query()
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        $posts = Post::query()
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        $parentComments = Comment::query()
            ->root()
            ->latest()
            ->limit(100)
            ->get();

        return view('admin.comments.create', compact(
            'comment',
            'products',
            'posts',
            'parentComments'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateComment($request);

        $validated['approved'] = $request->boolean('approved');
        $validated['is_admin'] = $request->boolean('is_admin');

        $validated = $this->resolveCommentable($validated);

        Comment::create($validated);

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'کامنت با موفقیت ایجاد شد.');
    }

    public function show(Comment $comment)
    {
        $comment->load([
            'user',
            'parent',
            'replies.user',
            'commentable',
        ]);

        return view('admin.comments.show', compact('comment'));
    }

    public function edit(Comment $comment)
    {
        $comment->load([
            'user',
            'parent',
            'commentable',
        ]);

        $products = Product::query()
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        $posts = Post::query()
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        $parentComments = Comment::query()
            ->root()
            ->where('id', '!=', $comment->id)
            ->latest()
            ->limit(100)
            ->get();

        return view('admin.comments.edit', compact(
            'comment',
            'products',
            'posts',
            'parentComments'
        ));
    }

    public function update(Request $request, Comment $comment)
    {
        $validated = $this->validateComment($request, $comment);

        $validated['approved'] = $request->boolean('approved');
        $validated['is_admin'] = $request->boolean('is_admin');

        $validated = $this->resolveCommentable($validated);

        if ((int) ($validated['parent_id'] ?? 0) === (int) $comment->id) {
            return back()
                ->withInput()
                ->with('error', 'کامنت نمی‌تواند والد خودش باشد.');
        }

        $comment->update($validated);

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'کامنت با موفقیت ویرایش شد.');
    }

    public function destroy(Comment $comment)
    {
        $comment->replies()->delete();
        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'کامنت با موفقیت حذف شد.');
    }

    public function approve(Comment $comment)
    {
        $comment->update([
            'approved' => true,
        ]);

        return back()->with('success', 'کامنت تأیید شد.');
    }

    public function unapprove(Comment $comment)
    {
        $comment->update([
            'approved' => false,
        ]);

        return back()->with('success', 'کامنت از حالت تأیید خارج شد.');
    }

    public function reply(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'approved' => ['nullable', 'boolean'],
        ]);

        Comment::create([
            'commentable_id' => $comment->commentable_id,
            'commentable_type' => $comment->commentable_type,

            'user_id' => auth()->id(),

            'name' => auth()->user()?->name ?? 'Admin',
            'email' => auth()->user()?->email,

            'message' => $validated['message'],
            'rating' => null,

            'approved' => $request->boolean('approved', true),
            'parent_id' => $comment->id,
            'is_admin' => true,
        ]);

        return back()->with('success', 'پاسخ ادمین ثبت شد.');
    }

    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:comments,id'],
        ]);

        Comment::query()
            ->whereIn('id', $validated['ids'])
            ->update(['approved' => true]);

        return back()->with('success', 'کامنت‌های انتخاب‌شده تأیید شدند.');
    }

    public function bulkUnapprove(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:comments,id'],
        ]);

        Comment::query()
            ->whereIn('id', $validated['ids'])
            ->update(['approved' => false]);

        return back()->with('success', 'کامنت‌های انتخاب‌شده رد شدند.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:comments,id'],
        ]);

        $comments = Comment::query()
            ->whereIn('id', $validated['ids'])
            ->get();

        foreach ($comments as $comment) {
            $comment->replies()->delete();
            $comment->delete();
        }

        return back()->with('success', 'کامنت‌های انتخاب‌شده حذف شدند.');
    }

    private function validateComment(Request $request, ?Comment $comment = null): array
    {
        return $request->validate([
            'commentable_type_key' => [
                'required',
                'string',
                Rule::in(['product', 'post']),
            ],

            'commentable_id' => [
                'required',
                'integer',
            ],

            'user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'message' => [
                'required',
                'string',
                'max:5000',
            ],

            'rating' => [
                'nullable',
                'integer',
                'min:1',
                'max:5',
            ],

            'approved' => [
                'nullable',
                'boolean',
            ],

            'parent_id' => [
                'nullable',
                'integer',
                'exists:comments,id',
            ],

            'is_admin' => [
                'nullable',
                'boolean',
            ],
        ]);
    }

    private function resolveCommentable(array $validated): array
    {
        $typeKey = $validated['commentable_type_key'];
        unset($validated['commentable_type_key']);

        if ($typeKey === 'product') {
            $validated['commentable_type'] = Product::class;

            Product::query()
                ->whereKey($validated['commentable_id'])
                ->firstOrFail();
        }

        if ($typeKey === 'post') {
            $validated['commentable_type'] = Post::class;

            Post::query()
                ->whereKey($validated['commentable_id'])
                ->firstOrFail();
        }

        return $validated;
    }
}

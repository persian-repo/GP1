@extends('admin.layouts.app')

@section('title', 'ویرایش کامنت')
@section('page_title', 'ویرایش کامنت')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800">ویرایش کامنت #{{ $comment->id }}</h2>
        </div>

        <form method="POST" action="{{ route('admin.comments.update', $comment) }}">
            @csrf
            @method('PUT')

            {{-- نوع و شناسه --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">نوع</label>
                    <select name="commentable_type_key" id="typeKey" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                            onchange="toggleCommentableSelect()">
                        <option value="product" @selected(old('commentable_type_key', $comment->commentable_type === 'App\\Models\\Product' ? 'product' : '') === 'product')>محصول</option>
                        <option value="post" @selected(old('commentable_type_key', $comment->commentable_type === 'App\\Models\\Post' ? 'post' : '') === 'post')>نوشته</option>
                    </select>
                    @error('commentable_type_key')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">مربوط به</label>
                    <select name="commentable_id" id="productSelect" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none {{ old('commentable_type_key', $comment->commentable_type === 'App\\Models\\Post' ? 'post' : 'product') === 'post' ? 'hidden' : '' }}">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @selected(old('commentable_id', $comment->commentable_id) == $product->id)>{{ $product->title }}</option>
                        @endforeach
                    </select>
                    <select name="commentable_id" id="postSelect" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none {{ old('commentable_type_key', $comment->commentable_type === 'App\\Models\\Post' ? 'post' : 'product') === 'product' ? 'hidden' : '' }}">
                        @foreach($posts as $post)
                            <option value="{{ $post->id }}" @selected(old('commentable_id', $comment->commentable_id) == $post->id)>{{ $post->title }}</option>
                        @endforeach
                    </select>
                    @error('commentable_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- کاربر --}}
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">کاربر (ID)</label>
                <input type="number" name="user_id" value="{{ old('user_id', $comment->user_id) }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                @error('user_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- اطلاعات تماس --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">نام</label>
                    <input type="text" name="name" value="{{ old('name', $comment->name) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('name')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">ایمیل</label>
                    <input type="email" name="email" value="{{ old('email', $comment->email) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('email')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- پیام --}}
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">پیام</label>
                <textarea name="message" rows="5" required
                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('message', $comment->message) }}</textarea>
                @error('message')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- امتیاز و والد --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">امتیاز (۱-۵)</label>
                    <select name="rating" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">بدون امتیاز</option>
                        @for($i=5; $i>=1; $i--)
                            <option value="{{ $i }}" @selected(old('rating', $comment->rating) == $i)>{{ $i }}</option>
                        @endfor
                    </select>
                    @error('rating')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">والد</label>
                    <select name="parent_id" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">بدون والد</option>
                        @foreach($parentComments as $parentComment)
                            <option value="{{ $parentComment->id }}" @selected(old('parent_id', $comment->parent_id) == $parentComment->id)>{{ $parentComment->name ?? 'کاربر' }}: {{ \Illuminate\Support\Str::limit($parentComment->message, 50) }}</option>
                        @endforeach
                    </select>
                    @error('parent_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- وضعیت‌ها --}}
            <div class="flex flex-wrap gap-6 mt-6">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="approved" value="1" @checked(old('approved', $comment->approved)) class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-gray-700">تأیید شده</span>
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_admin" value="1" @checked(old('is_admin', $comment->is_admin)) class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-gray-700">ادمین</span>
                </label>
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.comments.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition-colors">انصراف</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition-colors">ذخیره تغییرات</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleCommentableSelect() {
        const type = document.getElementById('typeKey').value;
        document.getElementById('productSelect').classList.toggle('hidden', type !== 'product');
        document.getElementById('postSelect').classList.toggle('hidden', type !== 'post');
    }
</script>
@endsection
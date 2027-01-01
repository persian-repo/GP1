@extends('admin.layouts.app')

@section('title', 'ویرایش نوشته')
@section('page_title', 'ویرایش نوشته')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800">ویرایش نوشته «{{ $post->title }}»</h2>
        </div>

        <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">عنوان نوشته</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('title')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">نامک (slug)</label>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('slug')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">چکیده</label>
                <textarea name="excerpt" rows="3"
                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                          placeholder="خلاصه‌ای از نوشته ...">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">محتوا</label>
                <textarea name="content" rows="12"
                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                          placeholder="محتوای اصلی نوشته ...">{{ old('content', $post->content) }}</textarea>
                @error('content')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- دسته‌بندی --}}
            @if(isset($categories) && $categories->isNotEmpty())
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-600 mb-2">دسته‌بندی</label>
                <div class="flex flex-wrap gap-3">
                    @foreach($categories as $cat)
                        @php
                            $checked = is_array(old('categories'))
                                ? in_array($cat->id, old('categories'))
                                : $post->categories->contains($cat->id);
                        @endphp
                        <label class="flex items-center gap-2 bg-gray-50 rounded-xl px-4 py-2 cursor-pointer hover:bg-gray-100 transition">
                            <input type="checkbox" name="categories[]" value="{{ $cat->id }}"
                                   @checked($checked)
                                   class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-gray-700">{{ $cat->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('categories')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            @endif

            {{-- برچسب‌ها --}}
            @if(isset($tags) && $tags->isNotEmpty())
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-600 mb-2">برچسب‌ها</label>
                <div class="flex flex-wrap gap-3">
                    @foreach($tags as $tag)
                        @php
                            $checked = is_array(old('tags'))
                                ? in_array($tag->id, old('tags'))
                                : $post->tags->contains($tag->id);
                        @endphp
                        <label class="flex items-center gap-2 bg-indigo-50 rounded-full px-4 py-1.5 cursor-pointer hover:bg-indigo-100 transition">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                   @checked($checked)
                                   class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-xs text-indigo-700">{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('tags')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            @endif

            {{-- محصولات مرتبط --}}
            @if(isset($products) && $products->isNotEmpty())
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-600 mb-2">محصولات مرتبط</label>
                <select name="products[]" multiple size="5"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @foreach($products as $product)
                        @php
                            $selected = is_array(old('products'))
                                ? in_array($product->id, old('products'))
                                : $post->products->contains($product->id);
                        @endphp
                        <option value="{{ $product->id }}" @selected($selected)>
                            {{ $product->title ?? $product->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">با نگه‌داشتن Ctrl (یا Cmd) می‌توانید چند محصول انتخاب کنید.</p>
            </div>
            @endif

            {{-- تصویر شاخص --}}
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-600 mb-2">تصویر شاخص</label>
                <div class="flex items-start gap-4">
                    <div class="w-24 h-24 rounded-xl bg-gray-100 overflow-hidden flex-shrink-0" id="thumbnailPreviewContainer">
                        @if($post->thumbnail)
                            <img src="{{ $post->thumbnail_url ?? asset('storage/'.$post->thumbnail) }}" alt="thumbnail" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div>
                        <input type="file" name="thumbnail" accept="image/*"
                               class="text-sm text-gray-500 file:mr-2 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                               onchange="previewThumbnail(event)">
                        <p class="text-xs text-gray-400 mt-2">jpg, jpeg, png, webp (حداکثر ۱ مگابایت)</p>
                        @error('thumbnail')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- وضعیت + تاریخ انتشار + ویژه --}}
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">وضعیت انتشار</label>
                    <select name="status" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="draft" @selected(old('status', $post->status) === 'draft')>پیش‌نویس</option>
                        <option value="published" @selected(old('status', $post->status) === 'published')>منتشر شده</option>
                        <option value="scheduled" @selected(old('status', $post->status) === 'scheduled')>زمان‌بندی شده</option>
                    </select>
                    @error('status')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">تاریخ انتشار</label>
                    <input type="datetime-local" name="published_at"
                           value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('published_at')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-4 flex items-center gap-3">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured))
                       class="w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <span class="text-sm text-gray-600">نوشته ویژه</span>
            </div>

            <input type="hidden" name="author_id" value="{{ old('author_id', $post->author_id) }}">

            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.posts.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition-colors">انصراف</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition-colors">ذخیره تغییرات</button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewThumbnail(event) {
        const file = event.target.files[0];
        if (!file) return;
        const container = document.getElementById('thumbnailPreviewContainer');
        container.innerHTML = '';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'w-full h-full object-cover';
        container.appendChild(img);
    }
</script>
@endsection
@php
    $isEdit = $post && $post->exists;

    $formAction = $isEdit
        ? route('admin.posts.update', $post)
        : route('admin.posts.store');

    $cardId    = $isEdit ? $post->id : 'new';
    $previewId = 'thumbnail-preview-' . $cardId;

    $oldCategories = old('categories', $isEdit ? $post->categories->pluck('id')->toArray() : []);
    $oldTags       = old('tags',       $isEdit ? $post->tags->pluck('id')->toArray()       : []);
    $oldProducts   = old('products',   $isEdit ? $post->products->pluck('id')->toArray()   : []);

    $defaultStatus = old('status', $isEdit ? $post->status : 'published');
@endphp

<div class="post-card" data-post-id="{{ $cardId }}">

    {{-- ═══════ Header ═══════ --}}
    <div class="flex items-center gap-3 p-3">

        <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
            @if($isEdit && $post->thumbnail)
                <img src="{{ asset('storage/posts/' . $post->thumbnail) }}" alt="" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16"/></svg>
                </div>
            @endif
        </div>

        <div class="flex-1 min-w-0">
            <div class="font-medium text-gray-800 truncate">
                {{ $isEdit ? $post->title : 'نوشته جدید' }}
                @if($isEdit && $post->is_featured)
                    <span class="text-xs text-amber-500 mr-1">★</span>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-1.5 mt-1 text-xs">
                @if($isEdit)
                    @if($post->status === 'published')
                        <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-700 rounded">منتشر شده</span>
                    @elseif($post->status === 'scheduled')
                        <span class="px-1.5 py-0.5 bg-blue-50 text-blue-700 rounded">زمان‌بندی</span>
                    @else
                        <span class="px-1.5 py-0.5 bg-amber-50 text-amber-700 rounded">پیش‌نویس</span>
                    @endif
                    <span class="text-gray-400">{{ $post->published_at?->format('Y/m/d') ?? $post->created_at?->format('Y/m/d') }}</span>
                    @if($post->categories->isNotEmpty())
                        <span class="text-gray-400">·</span>
                        <span class="text-gray-500 truncate">{{ $post->categories->pluck('name')->implode('، ') }}</span>
                    @endif
                @else
                    <span class="text-gray-400">فرم زیر را پر کنید</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-1 flex-shrink-0">
            @if($isEdit)
                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                      onsubmit="return confirm('حذف «{{ $post->title }}»؟')" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50" title="حذف">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>

                <button type="button" onclick="toggleCard({{ $post->id }})"
                        class="btn-expand px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                    ویرایش
                </button>
            @else
                <button type="button" onclick="closeNewCard()"
                        class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                    انصراف
                </button>
            @endif
        </div>
    </div>

    {{-- ═══════ Form Body ═══════ --}}
    <div class="post-card-body" hidden>
        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="field-label">عنوان</label>
                    <input type="text" name="title" required
                           value="{{ old('title', $isEdit ? $post->title : '') }}"
                           class="field-input">
                </div>
                <div>
                    <label class="field-label">نامک (slug) — خالی بگذارید تا خودکار ساخته شود</label>
                    <input type="text" name="slug" dir="ltr"
                           value="{{ old('slug', $isEdit ? $post->slug : '') }}"
                           class="field-input" style="font-family: monospace;">
                </div>
            </div>

            <div class="mt-4">
                <label class="field-label">چکیده</label>
                <textarea name="excerpt" rows="2" class="field-input"
                          placeholder="خلاصه‌ای کوتاه برای نمایش در لیست‌ها">{{ old('excerpt', $isEdit ? $post->excerpt : '') }}</textarea>
            </div>

            {{-- ══════════════════════════════════════
                 Content Editor با نوار ابزار HTML
                 ══════════════════════════════════════ --}}
            <div class="mt-4">
                <label class="field-label">محتوا</label>

                <div class="content-editor">

                    {{-- Toolbar --}}
                    <div class="editor-toolbar">
                        <button type="button" class="tb-btn" onclick="tbWrap(this,'<strong>','</strong>')" title="ضخیم"><b>B</b></button>
                        <button type="button" class="tb-btn" onclick="tbWrap(this,'<em>','</em>')" title="مورب"><i>I</i></button>
                        <button type="button" class="tb-btn" onclick="tbWrap(this,'<h2>','</h2>')" title="سرتیتر H2">H2</button>
                        <button type="button" class="tb-btn" onclick="tbWrap(this,'<h3>','</h3>')" title="سرتیتر H3">H3</button>
                        <button type="button" class="tb-btn" onclick="tbWrap(this,'<p>','</p>')" title="پاراگراف">P</button>

                        <span class="tb-divider"></span>

                        <button type="button" class="tb-btn" onclick="tbList(this,'ul')" title="لیست نقطه‌ای">• لیست</button>
                        <button type="button" class="tb-btn" onclick="tbList(this,'ol')" title="لیست شماره‌دار">1. لیست</button>
                        <button type="button" class="tb-btn" onclick="tbWrap(this,'<blockquote>','</blockquote>')" title="نقل قول">❝</button>
                        <button type="button" class="tb-btn" onclick="tbWrap(this,'<pre><code>','</code></pre>')" title="بلوک کد">{ }</button>
                        <button type="button" class="tb-btn" onclick="tbInsert(this,'\n<hr>\n')" title="خط جداکننده">—</button>

                        <span class="tb-divider"></span>

                        <button type="button" class="tb-btn" onclick="tbLink(this)" title="لینک">🔗</button>
                        <button type="button" class="tb-btn" onclick="tbImageUrl(this)" title="تصویر با URL">🖼</button>
                        <button type="button" class="tb-btn" onclick="tbImageUpload(this)" title="آپلود تصویر">📤</button>
                        <button type="button" class="tb-btn" onclick="tbVideo(this)" title="ویدئو (یوتیوب/آپارات)">▶</button>
                        <button type="button" class="tb-btn" onclick="tbTable(this)" title="جدول">▦</button>
                    </div>

                    {{-- Textarea --}}
                    <textarea name="content" rows="14" class="field-input"
                              id="content-{{ $cardId }}"
                              style="font-family: 'Courier New', monospace; font-size: 0.8rem; border-radius: 0 0 8px 8px;"
                              placeholder="محتوای نوشته را اینجا بنویسید — می‌توانید HTML هم استفاده کنید یا از دکمه‌های بالا کمک بگیرید...">{{ old('content', $isEdit ? $post->content : '') }}</textarea>

                    {{-- Hidden file input for image upload --}}
                    <input type="file" accept="image/*" hidden
                           onchange="tbImageUploadHandler(this)">
                </div>

                <p class="text-xs text-gray-400 mt-1">
                    💡 می‌توانید مستقیم HTML وارد کنید. برای پیش‌نمایش، بعد از ذخیره صفحه را در سایت ببینید.
                </p>
            </div>

            {{-- Categories --}}
            @if($categories->isNotEmpty())
                <div class="mt-4">
                    <label class="field-label">دسته‌بندی</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($categories as $cat)
                            <label class="chip">
                                <input type="checkbox" name="categories[]" value="{{ $cat->id }}"
                                       @checked(in_array($cat->id, (array) $oldCategories))>
                                {{ $cat->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Tags --}}
            @if($tags->isNotEmpty())
                <div class="mt-4">
                    <label class="field-label">برچسب‌ها</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($tags as $tag)
                            <label class="chip">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                       @checked(in_array($tag->id, (array) $oldTags))>
                                {{ $tag->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Products --}}
            @if($products->isNotEmpty())
                <div class="mt-4">
                    <label class="field-label">محصولات مرتبط</label>
                    <select name="products[]" multiple size="4" class="field-input">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                    @selected(in_array($product->id, (array) $oldProducts))>
                                {{ $product->title }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Ctrl/Cmd را نگه دارید برای انتخاب چندتایی.</p>
                </div>
            @endif

            {{-- Thumbnail --}}
            <div class="mt-4">
                <label class="field-label">تصویر شاخص</label>
                <div class="flex items-start gap-3">
                    <div class="thumbnail-preview" id="{{ $previewId }}">
                        @if($isEdit && $post->thumbnail)
                            <img src="{{ asset('storage/posts/' . $post->thumbnail) }}" alt="">
                        @else
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        @endif
                    </div>
                    <div class="flex-1">
                        <input type="file" name="thumbnail" accept="image/*"
                               class="text-sm text-gray-500 file:mr-2 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                               onchange="previewThumbnail(event, '{{ $previewId }}')">
                        <p class="text-xs text-gray-400 mt-1">jpg, jpeg, png, webp (حداکثر ۱ مگابایت)</p>
                    </div>
                </div>
            </div>

            {{-- Status + Published at --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="field-label">وضعیت</label>
                    <select name="status" class="field-input">
                        <option value="draft"     @selected($defaultStatus === 'draft')>پیش‌نویس</option>
                        <option value="published" @selected($defaultStatus === 'published')>منتشر شده</option>
                        <option value="scheduled" @selected($defaultStatus === 'scheduled')>زمان‌بندی شده</option>
                    </select>
                </div>
                <div>
                    <label class="field-label">تاریخ انتشار</label>
                    <input type="datetime-local" name="published_at"
                           value="{{ old('published_at', $isEdit ? $post->published_at?->format('Y-m-d\TH:i') : '') }}"
                           class="field-input">
                </div>
            </div>

            <div class="mt-4 flex items-center gap-2">
                <input type="checkbox" name="is_featured" value="1"
                       @checked(old('is_featured', $isEdit && $post->is_featured))
                       class="w-4 h-4 rounded border-gray-300 text-indigo-600">
                <span class="text-sm text-gray-600">نوشته ویژه</span>
            </div>

            <div class="flex justify-end gap-2 mt-6 pt-4 border-t border-gray-200">
                @if(!$isEdit)
                    <button type="button" onclick="closeNewCard()"
                            class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
                        انصراف
                    </button>
                @endif
                <button type="submit"
                        class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium">
                    {{ $isEdit ? 'ذخیره تغییرات' : 'ایجاد نوشته' }}
                </button>
            </div>
        </form>
    </div>
</div>
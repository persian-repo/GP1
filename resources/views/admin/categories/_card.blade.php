@php
    $isEdit = $category && $category->exists;

    $formAction = $isEdit
        ? route('admin.categories.update', $category)
        : route('admin.categories.store');

    $cardId    = $isEdit ? $category->id : 'new';
    $previewId = 'icon-preview-' . $cardId;
@endphp

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden transition-all hover:border-gray-300"
     data-category-id="{{ $cardId }}">

    {{-- ═══════ هدر کارت ═══════ --}}
    <div class="flex items-center gap-3 p-3">

        {{-- آیکن --}}
        <div class="w-10 h-10 rounded-lg bg-gray-100 flex-shrink-0 flex items-center justify-center overflow-hidden">
            @if($isEdit && $category->icon)
                <img src="{{ asset('storage/' . $category->icon) }}" alt="" class="w-full h-full object-cover">
            @else
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            @endif
        </div>

        {{-- اطلاعات --}}
        <div class="flex-1 min-w-0">
            <div class="font-medium text-gray-800 truncate text-sm">
                {{ $isEdit ? $category->title : 'دسته‌بندی جدید' }}
            </div>
            <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-[11px]">
                @if($isEdit)
                    <span class="text-gray-400 font-mono truncate max-w-[120px]" dir="ltr">{{ $category->slug }}</span>

                    @if($category->is_active)
                        <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-700 rounded">فعال</span>
                    @else
                        <span class="px-1.5 py-0.5 bg-gray-100 text-gray-600 rounded">غیرفعال</span>
                    @endif

                    @if($category->parent)
                        <span class="text-gray-400">·</span>
                        <span class="text-gray-500 truncate">در: {{ $category->parent->title }}</span>
                    @endif

                    @if(($category->products_count ?? 0) > 0)
                        <span class="text-gray-400">·</span>
                        <span class="text-indigo-600">{{ $category->products_count }} محصول</span>
                    @endif
                @else
                    <span class="text-gray-400">فرم زیر را پر کنید</span>
                @endif
            </div>
        </div>

        {{-- عملیات --}}
        <div class="flex items-center gap-1 flex-shrink-0">
            @if($isEdit)
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                      onsubmit="return confirm('حذف «{{ $category->title }}»؟')" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="p-2 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                            title="حذف">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>

                <button type="button" onclick="toggleCategoryCard('{{ $cardId }}')"
                        class="btn-expand px-3 py-1.5 text-xs bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    ویرایش
                </button>
            @else
                <button type="button" onclick="closeNewCategoryCard()"
                        class="px-3 py-1.5 text-xs bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    انصراف
                </button>
            @endif
        </div>
    </div>

    {{-- ═══════ فرم (مخفی برای edit، باز برای new) ═══════ --}}
    <div class="category-card-body border-t border-gray-100 bg-gray-50/40 p-4"
         @if($isEdit) hidden @endif>

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            {{-- عنوان --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">عنوان</label>
                <input type="text" name="title"
                       value="{{ old('title', $isEdit ? $category->title : '') }}"
                       required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                @error('title')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- نامک --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">نامک (slug)</label>
                <input type="text" name="slug"
                       value="{{ old('slug', $isEdit ? $category->slug : '') }}"
                       dir="ltr"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                <p class="text-[10px] text-gray-400 mt-1">خالی بگذارید تا خودکار ساخته شود</p>
                @error('slug')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- والد --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">دسته والد</label>
                <select name="parent_id"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                    <option value="">بدون والد (دسته اصلی)</option>
                    @foreach($parents as $p)
                        @if($isEdit && $p->id === $category->id)
                            @continue
                        @endif
                        <option value="{{ $p->id }}"
                            @selected(old('parent_id', $isEdit ? $category->parent_id : null) == $p->id)>
                            {{ $p->title }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ترتیب + فعال --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">ترتیب</label>
                    <input type="number" name="order" min="0"
                           value="{{ old('order', $isEdit ? $category->order : 0) }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                    @error('order')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-2 cursor-pointer pb-2.5 select-none">
                        <input type="checkbox" name="is_active" value="1"
                               @checked(old('is_active', $isEdit ? $category->is_active : true))
                               class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700">فعال باشد</span>
                    </label>
                </div>
            </div>

            {{-- آیکون --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">آیکون</label>
                <div class="flex items-start gap-3">

                    <div class="w-16 h-16 rounded-lg bg-white border border-gray-200 flex items-center justify-center flex-shrink-0 overflow-hidden icon-preview"
                         id="{{ $previewId }}">
                        @if($isEdit && $category->icon)
                            <img src="{{ asset('storage/' . $category->icon) }}" alt="" class="w-full h-full object-cover">
                        @else
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <input type="file" name="icon" accept="image/*"
                               onchange="previewCategoryIcon(event, '{{ $previewId }}')"
                               class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="text-[10px] text-gray-400 mt-1">jpg, png, webp (حداکثر ۲ مگابایت)</p>

                        @if($isEdit && $category->icon)
                            <label class="flex items-center gap-1.5 mt-1.5 text-[11px] text-gray-500 cursor-pointer select-none">
                                <input type="checkbox" name="remove_icon" value="1"
                                       @checked(old('remove_icon'))
                                       class="w-3.5 h-3.5 rounded border-gray-300 text-rose-500 focus:ring-rose-500">
                                حذف آیکون فعلی
                            </label>
                        @endif

                        @error('icon')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- دکمه‌ها --}}
            <div class="flex justify-end gap-2 pt-3 mt-1 border-t border-gray-200">
                @if(!$isEdit)
                    <button type="button" onclick="closeNewCategoryCard()"
                            class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        انصراف
                    </button>
                @endif
                <button type="submit"
                        class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    {{ $isEdit ? 'ذخیره تغییرات' : 'ایجاد دسته‌بندی' }}
                </button>
            </div>

        </form>
    </div>

</div>
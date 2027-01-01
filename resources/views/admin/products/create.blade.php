@extends('admin.layouts.app')

@section('title', 'ایجاد محصول جدید')
@section('page_title', 'ایجاد محصول')

@section('content')
<div class="max-w-4xl mx-auto" style="padding-bottom: calc(64px + 96px + env(safe-area-inset-bottom, 0px));">

    <form method="POST" action="{{ route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="space-y-4 sm:space-y-6"
          x-data="{ submitting: false }"
          @submit="submitting = true">
        @csrf

        {{-- ═══════ اطلاعات اصلی ═══════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 lg:p-8">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-800">اطلاعات اصلی</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">عنوان محصول <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('title')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">نامک (slug)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" dir="ltr"
                           placeholder="خالی بگذارید تا خودکار ساخته شود"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                    <p class="text-xs text-gray-400 mt-1">خالی بگذارید تا از عنوان ساخته شود</p>
                    @error('slug')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">کد محصول (SKU) <span class="text-rose-500">*</span></label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required dir="ltr"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('sku')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">دسته‌بندی <span class="text-rose-500">*</span></label>
                    <select name="category_id" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">انتخاب کنید</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->title }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- ═══════ قیمت و موجودی ═══════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 lg:p-8">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-800">قیمت و موجودی</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">قیمت فروش (تومان) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="0" dir="ltr"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('price')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">
                        قیمت تمام شده <span class="text-gray-400 text-xs">اختیاری</span>
                    </label>
                    <input type="number" name="cost" value="{{ old('cost') }}" min="0" dir="ltr"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('cost')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">موجودی <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" required min="0" dir="ltr"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('stock')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-5 pt-5 border-t border-gray-100">
                {{-- وضعیت فعال: pill toggle --}}
                <label class="flex items-center justify-between gap-3 p-3 bg-gray-50 rounded-xl cursor-pointer active:bg-gray-100 transition">
                    <div>
                        <p class="text-sm font-medium text-gray-700">محصول فعال باشد</p>
                        <p class="text-xs text-gray-400 mt-0.5">محصولات غیرفعال در فروشگاه نمایش داده نمی‌شوند</p>
                    </div>
                    <input type="checkbox" name="is_active" value="1" class="peer sr-only"
                           @checked(old('is_active', true))>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition-all
                                 bg-gray-100 text-gray-500
                                 peer-checked:bg-emerald-50 peer-checked:text-emerald-700
                                 peer-focus:ring-2 peer-focus:ring-indigo-500 peer-focus:ring-offset-1">
                        <span class="peer-checked:hidden">غیرفعال</span>
                        <span class="hidden peer-checked:inline">فعال</span>
                    </span>
                </label>
            </div>
        </div>

        {{-- ═══════ تصویر و توضیحات ═══════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 lg:p-8">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-800">تصویر و توضیحات</h2>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">تصویر شاخص</label>
                <div class="flex flex-col sm:flex-row items-start gap-4">
                    <div class="w-24 h-24 rounded-xl bg-gray-100 overflow-hidden flex-shrink-0 flex items-center justify-center"
                         id="thumbnailPreviewContainer">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="w-full sm:flex-1">
                        <input type="file" name="thumbnail" accept="image/*"
                               class="block w-full text-sm text-gray-500 file:me-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer"
                               onchange="previewThumbnail(event)">
                        <p class="text-xs text-gray-400 mt-2">jpg، png، webp — حداکثر ۴ مگابایت</p>
                        @error('thumbnail')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-600 mb-1.5">توضیحات</label>
                <textarea name="description" rows="6"
                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                          placeholder="توضیحات محصول ...">{{ old('description') }}</textarea>
                @error('description')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- ═══════ دکمه‌ها: دسکتاپ ═══════ --}}
        <div class="hidden lg:flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}"
               class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition">
                انصراف
            </a>
            <button type="submit" :disabled="submitting"
                    class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white rounded-xl text-sm font-medium transition flex items-center gap-2">
                <svg x-show="submitting" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                <span x-text="submitting ? 'در حال ذخیره...' : 'ایجاد محصول'"></span>
            </button>
        </div>

        {{-- ═══════ نوار دکمه‌های موبایل ═══════ --}}
        <div class="lg:hidden"
             style="position: fixed; left: 0; right: 0; bottom: 0;
                    z-index: 60;
                    padding-bottom: env(safe-area-inset-bottom, 0px);">

            <div style="height: 24px;
                        background: linear-gradient(to top, rgba(249,250,251,0.95), transparent);
                        pointer-events: none;"></div>

            <div style="background: #ffffff;
                        border-top: 1px solid #e5e7eb;
                        box-shadow: 0 -8px 32px rgba(0,0,0,0.10);
                        padding: 14px 16px 16px;">

                <div style="display: flex; gap: 12px; align-items: stretch;">

                    <a href="{{ route('admin.products.index') }}"
                       class="flex items-center justify-center gap-2 transition active:scale-[0.97]"
                       style="flex: 0 0 42%;
                              height: 54px;
                              border: 2px solid #e5e7eb;
                              border-radius: 16px;
                              background: #ffffff;
                              color: #374151;
                              font-weight: 700;
                              font-size: 15px;
                              text-decoration: none;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        انصراف
                    </a>

                    <button type="submit"
                            :disabled="submitting"
                            class="flex items-center justify-center gap-2 transition active:scale-[0.97] disabled:opacity-60"
                            style="flex: 1;
                                   height: 54px;
                                   border: 0;
                                   border-radius: 16px;
                                   background: linear-gradient(135deg, #6366f1, #8b5cf6);
                                   color: #ffffff;
                                   font-weight: 800;
                                   font-size: 15px;
                                   cursor: pointer;
                                   box-shadow: 0 8px 20px rgba(99,102,241,0.35);">

                        <svg x-show="submitting" x-cloak width="18" height="18" class="animate-spin"
                             fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                        </svg>

                        <svg x-show="!submitting" width="18" height="18" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>

                        <span x-text="submitting ? 'در حال ذخیره...' : 'ایجاد محصول'"></span>
                    </button>
                </div>
            </div>
        </div>

    </form>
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
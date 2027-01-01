@extends('admin.layouts.app')

@section('title', 'ویرایش محصول')
@section('page_title', 'ویرایش محصول')

@section('content')
<div x-data="{ submitting: false }" style="padding-bottom: calc(64px + 96px + env(safe-area-inset-bottom, 0px));">

<div class="max-w-5xl mx-auto space-y-4 sm:space-y-6 lg:space-y-8">

    {{-- ═══════════════════════════════════════════ --}}
    {{-- فرم اصلی محصول --}}
    {{-- ═══════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <h2 class="text-base sm:text-lg font-semibold text-gray-800">اطلاعات محصول</h2>
        </div>

        <form id="product-edit-form"
              method="POST"
              action="{{ route('admin.products.update', $product) }}"
              enctype="multipart/form-data"
              @submit="submitting = true">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">عنوان</label>
                    <input type="text" name="title" value="{{ old('title', $product->title) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('title')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">نامک (slug)</label>
                    <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" dir="ltr"
                           placeholder="خالی بگذارید تا خودکار ساخته شود"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                    <p class="text-xs text-gray-400 mt-1">خالی بگذارید تا از عنوان ساخته شود</p>
                    @error('slug')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">کد محصول (SKU)</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required dir="ltr"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('sku')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">دسته‌بندی</label>
                    <select name="category_id" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">انتخاب کنید</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->title }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">قیمت (تومان)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" dir="ltr"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('price')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">قیمت تمام شده (تومان)</label>
                    <input type="number" name="cost" value="{{ old('cost', $product->cost) }}" min="0" dir="ltr"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('cost')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">موجودی</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0" dir="ltr"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('stock')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- وضعیت فعال: pill toggle --}}
                <div class="md:pt-7">
                    <label class="flex items-center justify-between gap-3 p-3 bg-gray-50 rounded-xl cursor-pointer active:bg-gray-100 transition">
                        <div>
                            <p class="text-sm font-medium text-gray-700">محصول فعال باشد</p>
                            <p class="text-xs text-gray-400 mt-0.5">نمایش در فروشگاه</p>
                        </div>
                        <input type="checkbox" name="is_active" value="1" class="peer sr-only"
                               @checked(old('is_active', $product->is_active))>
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

            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-600 mb-1.5">توضیحات</label>
                <textarea name="description" rows="6"
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description', $product->description) }}</textarea>
                @error('description')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- تصویر شاخص --}}
            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-600 mb-2">تصویر شاخص</label>
                <div class="flex flex-col sm:flex-row items-start gap-4">
                    <div class="w-24 h-24 rounded-xl bg-gray-100 overflow-hidden shrink-0">
                        @if($product->thumbnail)
                            <img src="{{ asset('storage/products/' . $product->thumbnail) }}" alt="thumbnail" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="w-full sm:flex-1">
                        <input type="file" name="thumbnail" accept="image/*"
                               class="block w-full text-sm text-gray-500 file:me-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer">
                        <p class="text-xs text-gray-400 mt-2">jpg، png، webp — حداکثر ۴ مگابایت</p>
                        @error('thumbnail')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- دکمه‌های دسکتاپ --}}
            <div class="hidden lg:flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.products.index') }}"
                   class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition">انصراف</a>
                <button type="submit" :disabled="submitting"
                        class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white rounded-xl text-sm font-medium transition">
                    ذخیره تغییرات
                </button>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════ --}}
    {{-- گالری تصاویر --}}
    {{-- ═══════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                گالری <span class="text-xs font-normal text-gray-400">({{ $product->images->count() }})</span>
            </h3>
            <button type="button"
                    onclick="document.getElementById('addImageForm').classList.toggle('hidden')"
                    class="shrink-0 text-xs sm:text-sm text-indigo-600 hover:text-indigo-800 flex items-center gap-1 px-3 py-2 rounded-lg active:bg-indigo-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                افزودن
            </button>
        </div>

        {{-- فرم افزودن تصویر --}}
        <div id="addImageForm" class="hidden mb-5 p-4 bg-gray-50 rounded-xl">
            <form method="POST" action="{{ route('admin.products.images.store', $product) }}"
                  enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs text-gray-500 mb-1">فایل تصویر</label>
                    <input type="file" name="image" required accept="image/*"
                           class="w-full text-sm text-gray-500 file:me-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-indigo-50 file:text-indigo-700 file:cursor-pointer">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">متن جایگزین</label>
                    <input type="text" name="alt" placeholder="متن alt"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm">
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_main" value="1" id="is_main_check"
                           class="w-5 h-5 rounded border-gray-300 text-indigo-600 shrink-0">
                    <label for="is_main_check" class="text-sm text-gray-600">تصویر اصلی</label>
                </div>
                <button type="submit"
                        class="w-full py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition">
                    آپلود تصویر
                </button>
            </form>
        </div>

        {{-- شبکه تصاویر --}}
        @if($product->images->isEmpty())
            <p class="text-gray-400 text-sm text-center py-6">تصویری آپلود نشده است.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach($product->images as $image)
                    <div class="bg-gray-50 rounded-xl overflow-hidden border {{ $image->is_main ? 'ring-2 ring-indigo-500' : 'border-gray-200' }} relative group">

                        {{-- تصویر --}}
                        <div class="relative">
                            <img src="{{ asset('storage/products/' . $image->image) }}"
                                 alt="{{ $image->alt }}"
                                 class="w-full h-28 sm:h-32 object-cover">

                            @if($image->is_main)
                                <span class="absolute top-2 right-2 bg-indigo-600 text-white text-[10px] px-2 py-0.5 rounded-full font-medium">
                                    اصلی
                                </span>
                            @endif
                        </div>

                        {{-- متن alt --}}
                        @if($image->alt)
                            <p class="px-2 pt-2 text-[11px] text-gray-500 truncate">{{ $image->alt }}</p>
                        @endif

                        {{-- دکمه‌های عملیات: موبایل --}}
                        <div class="lg:hidden flex items-center gap-1 p-1.5 border-t border-gray-100">
                            @unless($image->is_main)
                                <form method="POST" action="{{ route('admin.products.images.set-main', [$product, $image]) }}" class="flex-1">
                                    @csrf
                                    <button class="w-full py-2 rounded-lg text-indigo-600 bg-white active:bg-indigo-50 text-[11px] font-medium flex items-center justify-center gap-1 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l14 9-7 4v-4l-7-4z"/></svg>
                                        اصلی
                                    </button>
                                </form>
                            @endunless

                            <button type="button"
                                    onclick="this.closest('.bg-gray-50').querySelector('.edit-alt-form').classList.toggle('hidden')"
                                    class="flex-1 py-2 rounded-lg text-gray-600 bg-white active:bg-gray-100 text-[11px] font-medium flex items-center justify-center gap-1 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                alt
                            </button>

                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}"
                                  onsubmit="return confirm('حذف شود؟')" class="flex-1">
                                @csrf @method('DELETE')
                                <button class="w-full py-2 rounded-lg text-rose-600 bg-white active:bg-rose-50 text-[11px] font-medium flex items-center justify-center gap-1 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    حذف
                                </button>
                            </form>
                        </div>

                        {{-- دکمه‌های عملیات: دسکتاپ (overlay) --}}
                        <div class="hidden lg:flex absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity items-center justify-center gap-2">
                            @unless($image->is_main)
                                <form method="POST" action="{{ route('admin.products.images.set-main', [$product, $image]) }}">
                                    @csrf
                                    <button class="p-2 bg-white rounded-lg text-indigo-600 hover:bg-indigo-50" title="تصویر اصلی">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l14 9-7 4v-4l-7-4z"/></svg>
                                    </button>
                                </form>
                            @endunless
                            <button type="button"
                                    onclick="this.closest('.relative').parentElement.querySelector('.edit-alt-form').classList.toggle('hidden')"
                                    class="p-2 bg-white rounded-lg text-gray-600 hover:bg-gray-100" title="ویرایش alt">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}"
                                  onsubmit="return confirm('حذف شود؟')">
                                @csrf @method('DELETE')
                                <button class="p-2 bg-white rounded-lg text-rose-600 hover:bg-rose-50" title="حذف">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>

                        {{-- فرم ویرایش alt (مخفی) --}}
                        <div class="edit-alt-form hidden p-2 bg-white border-t border-gray-100">
                            <form method="POST" action="{{ route('admin.products.images.update', [$product, $image]) }}" class="flex gap-2">
                                @csrf @method('PUT')
                                <input type="text" name="alt" value="{{ $image->alt }}" placeholder="متن alt"
                                       class="flex-1 border border-gray-200 rounded-lg px-2 py-2 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                <button type="submit"
                                        class="text-xs bg-indigo-600 text-white px-3 py-2 rounded-lg font-medium active:bg-indigo-700">
                                    ذخیره
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════ --}}
    {{-- ویژگی‌های کلیدی --}}
    {{-- ═══════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                ویژگی‌های کلیدی
            </h3>
            <button type="button"
                    onclick="document.getElementById('addFeatureForm').classList.toggle('hidden')"
                    class="shrink-0 text-xs sm:text-sm text-indigo-600 hover:text-indigo-800 flex items-center gap-1 px-3 py-2 rounded-lg active:bg-indigo-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                افزودن
            </button>
        </div>

        {{-- فرم افزودن --}}
        <div id="addFeatureForm" class="hidden mb-4 p-3 bg-gray-50 rounded-xl">
            <form method="POST" action="{{ route('admin.products.features.store', $product) }}" class="space-y-3">
                @csrf
                <input type="text" name="title" required placeholder="عنوان ویژگی"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                <button type="submit"
                        class="w-full py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl active:bg-indigo-700 transition">
                    افزودن ویژگی
                </button>
            </form>
        </div>

        {{-- لیست --}}
        <ul class="space-y-2">
            @forelse($product->keyFeatures as $feature)
                <li class="bg-gray-50 rounded-xl p-3">
                    {{-- موبایل: عمودی --}}
                    <div class="lg:hidden space-y-2">
                        <form method="POST" action="{{ route('admin.products.features.update', [$product, $feature]) }}" class="space-y-2">
                            @csrf @method('PUT')
                            <input type="text" name="title" value="{{ $feature->title }}"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <div class="flex gap-2">
                                <button type="submit"
                                        class="flex-1 py-2.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg active:bg-indigo-700 transition">
                                    ذخیره
                                </button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.products.features.destroy', [$product, $feature]) }}"
                              onsubmit="return confirm('حذف شود؟')">
                            @csrf @method('DELETE')
                            <button class="w-full py-2.5 bg-white border border-rose-200 text-rose-600 text-xs font-semibold rounded-lg active:bg-rose-50 transition">
                                حذف
                            </button>
                        </form>
                    </div>

                    {{-- دسکتاپ: افقی --}}
                    <div class="hidden lg:flex items-center justify-between">
                        <form method="POST" action="{{ route('admin.products.features.update', [$product, $feature]) }}"
                              class="flex items-center gap-2 flex-1">
                            @csrf @method('PUT')
                            <input type="text" name="title" value="{{ $feature->title }}"
                                   class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm w-64 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 px-2">ذخیره</button>
                        </form>
                        <form method="POST" action="{{ route('admin.products.features.destroy', [$product, $feature]) }}"
                              onsubmit="return confirm('حذف شود؟')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-500 hover:text-rose-700 px-2">حذف</button>
                        </form>
                    </div>
                </li>
            @empty
                <p class="text-gray-400 text-sm py-4 text-center">ویژگی‌ای ثبت نشده.</p>
            @endforelse
        </ul>
    </div>

    {{-- ═══════════════════════════════════════════ --}}
    {{-- گروه‌های مشخصات فنی --}}
    {{-- ═══════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                مشخصات فنی
            </h3>
            <button type="button"
                    onclick="document.getElementById('addGroupForm').classList.toggle('hidden')"
                    class="shrink-0 text-xs sm:text-sm text-indigo-600 hover:text-indigo-800 flex items-center gap-1 px-3 py-2 rounded-lg active:bg-indigo-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                گروه
            </button>
        </div>

        {{-- فرم افزودن گروه --}}
        <div id="addGroupForm" class="hidden mb-4 p-3 bg-gray-50 rounded-xl">
            <form method="POST" action="{{ route('admin.products.spec-groups.store', $product) }}" class="space-y-3">
                @csrf
                <input type="text" name="title" required placeholder="عنوان گروه (مثلاً: ابعاد، وزن)"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                <button type="submit"
                        class="w-full py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl active:bg-indigo-700 transition">
                    ایجاد گروه
                </button>
            </form>
        </div>

        @forelse($product->specGroups as $group)
            <div class="border border-gray-100 rounded-xl mb-4 p-3 sm:p-4">

                {{-- هدر گروه --}}
                <div class="mb-3">
                    {{-- موبایل --}}
                    <div class="lg:hidden space-y-2">
                        <form method="POST" action="{{ route('admin.products.spec-groups.update', [$product, $group]) }}" class="flex gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="title" value="{{ $group->title }}"
                                   class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                            <button type="submit"
                                    class="px-3 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg active:bg-indigo-700">
                                ذخیره
                            </button>
                        </form>
                        <div class="flex gap-2">
                            <button type="button"
                                    onclick="this.closest('.border').querySelector('.add-item-form').classList.toggle('hidden')"
                                    class="flex-1 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg active:bg-gray-200 transition">
                                + افزودن آیتم
                            </button>
                            <form method="POST" action="{{ route('admin.products.spec-groups.destroy', [$product, $group]) }}"
                                  onsubmit="return confirm('کل گروه و آیتم‌هایش حذف شوند؟')" class="flex-1">
                                @csrf @method('DELETE')
                                <button class="w-full py-2 bg-white border border-rose-200 text-rose-600 text-xs font-semibold rounded-lg active:bg-rose-50 transition">
                                    حذف گروه
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- دسکتاپ --}}
                    <div class="hidden lg:flex items-center justify-between">
                        <form method="POST" action="{{ route('admin.products.spec-groups.update', [$product, $group]) }}"
                              class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="title" value="{{ $group->title }}"
                                   class="font-medium text-sm border border-gray-200 rounded-lg px-3 py-1.5 w-56 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800">ذخیره</button>
                        </form>
                        <div class="flex items-center gap-3">
                            <button type="button"
                                    onclick="this.closest('.border').querySelector('.add-item-form').classList.toggle('hidden')"
                                    class="text-xs text-gray-500 hover:text-indigo-600">
                                + آیتم
                            </button>
                            <form method="POST" action="{{ route('admin.products.spec-groups.destroy', [$product, $group]) }}"
                                  onsubmit="return confirm('کل گروه و آیتم‌هایش حذف شوند؟')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-rose-500 hover:text-rose-700">حذف گروه</button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- فرم افزودن آیتم --}}
                <div class="add-item-form hidden mb-3 p-3 bg-gray-50 rounded-lg">
                    <form method="POST" action="{{ route('admin.products.spec-groups.items.store', [$product, $group]) }}"
                          class="space-y-2 sm:space-y-0 sm:flex sm:gap-2">
                        @csrf
                        <input type="text" name="title" required placeholder="عنوان (مثلاً: وزن)"
                               class="w-full sm:flex-1 border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <input type="text" name="value" placeholder="مقدار (مثلاً: ۵۰۰ گرم)"
                               class="w-full sm:w-40 border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <button type="submit"
                                class="w-full sm:w-auto px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg active:bg-indigo-700 transition">
                            افزودن
                        </button>
                    </form>
                </div>

                {{-- لیست آیتم‌ها --}}
                <ul class="space-y-2">
                    @forelse($group->items as $item)
                        <li class="bg-gray-50 rounded-lg p-2.5">
                            {{-- موبایل --}}
                            <div class="lg:hidden space-y-2">
                                <form method="POST" action="{{ route('admin.products.spec-groups.items.update', [$product, $group, $item]) }}" class="space-y-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="title" value="{{ $item->title }}" placeholder="عنوان"
                                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <input type="text" name="value" value="{{ $item->value }}" placeholder="مقدار"
                                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <div class="flex gap-2">
                                        <button type="submit"
                                                class="flex-1 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg active:bg-indigo-700">
                                            ذخیره
                                        </button>
                                        <button type="submit" form="delete-item-{{ $item->id }}"
                                                class="flex-1 py-2 bg-white border border-rose-200 text-rose-600 text-xs font-semibold rounded-lg active:bg-rose-50"
                                                onclick="return confirm('حذف شود؟')">
                                            حذف
                                        </button>
                                    </div>
                                </form>
                                <form id="delete-item-{{ $item->id }}" method="POST"
                                      action="{{ route('admin.products.spec-groups.items.destroy', [$product, $group, $item]) }}"
                                      class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>

                            {{-- دسکتاپ --}}
                            <div class="hidden lg:flex items-center justify-between text-sm">
                                <form method="POST" action="{{ route('admin.products.spec-groups.items.update', [$product, $group, $item]) }}"
                                      class="flex items-center gap-2 flex-1">
                                    @csrf @method('PUT')
                                    <input type="text" name="title" value="{{ $item->title }}"
                                           class="text-xs border border-gray-200 rounded px-2 py-1 w-32 focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <span class="text-gray-400">:</span>
                                    <input type="text" name="value" value="{{ $item->value }}"
                                           class="text-xs border border-gray-200 rounded px-2 py-1 flex-1 focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 px-2">ذخیره</button>
                                </form>
                                <form method="POST" action="{{ route('admin.products.spec-groups.items.destroy', [$product, $group, $item]) }}"
                                      onsubmit="return confirm('حذف شود؟')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-rose-500 hover:text-rose-700 mr-2">حذف</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <p class="text-xs text-gray-400 py-2 text-center">بدون آیتم</p>
                    @endforelse
                </ul>
            </div>
        @empty
            <p class="text-gray-400 text-sm text-center py-4">گروه مشخصاتی وجود ندارد.</p>
        @endforelse
    </div>

</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- نوار دکمه‌های چسبان موبایل --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="lg:hidden"
     style="position: fixed; left: 0; right: 0;
            bottom:0;
            z-index: 40;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            box-shadow: 0 -6px 24px rgba(0,0,0,0.08);
            padding: 12px 16px;">

    <div style="display: flex; gap: 12px; align-items: stretch;">

        <a href="{{ route('admin.products.index') }}"
           class="flex items-center justify-center gap-2 active:scale-[0.97] transition"
           style="flex: 0 0 38%; height: 52px;
                  border: 2px solid #e5e7eb; border-radius: 14px;
                  background: #ffffff; color: #374151;
                  font-weight: 700; font-size: 15px; text-decoration: none;">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            انصراف
        </a>

        <button type="submit"
                form="product-edit-form"
                :disabled="submitting"
                class="flex items-center justify-center gap-2 active:scale-[0.97] transition disabled:opacity-60"
                style="flex: 1; height: 52px;
                       border: 0; border-radius: 14px;
                       background: linear-gradient(135deg, #6366f1, #8b5cf6);
                       color: #ffffff; font-weight: 800; font-size: 15px;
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

            <span x-text="submitting ? 'در حال ذخیره...' : 'ذخیره تغییرات'"></span>
        </button>
    </div>
</div>

</div>{{-- بستن x-data --}}
@endsection
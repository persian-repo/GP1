@extends('admin.layouts.app')

@section('title', 'مدیریت محصولات')
@section('page_title', 'محصولات')

@section('content')

<style>
    /* ─── انیمیشن مودال ─── */
    .product-modal { opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0s linear 0.3s; }
    .product-modal.show { opacity: 1; visibility: visible; transition: opacity 0.3s ease, visibility 0s; }

    .product-modal-backdrop {
        opacity: 0; transition: opacity 0.3s ease;
    }
    .product-modal.show .product-modal-backdrop { opacity: 1; }

    .product-modal-panel {
        transform: translateY(100%);
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .product-modal.show .product-modal-panel { transform: translateY(0); }

    @media (min-width: 640px) {
        .product-modal-panel {
            transform: scale(0.95);
            transition: transform 0.25s ease;
        }
        .product-modal.show .product-modal-panel { transform: scale(1); }
    }
</style>

<div class="space-y-4 sm:space-y-6">

    {{-- ═══════ هدر ═══════ --}}
    <div class="flex items-center justify-between gap-3">
        <h2 class="text-base sm:text-lg font-bold text-gray-800">لیست محصولات</h2>
        <button type="button" onclick="openCreateProduct()"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white rounded-xl text-sm font-medium transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            <span class="hidden sm:inline">محصول جدید</span>
            <span class="sm:hidden">جدید</span>
        </button>
    </div>

    {{-- ═══════ آمار ═══════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl p-3 sm:p-4 shadow-sm border border-gray-100">
            <p class="text-[10px] sm:text-xs text-gray-400 mb-1">کل محصولات</p>
            <p class="text-xl sm:text-2xl font-bold text-gray-800">{{ $products->total() }}</p>
        </div>
        <div class="bg-white rounded-2xl p-3 sm:p-4 shadow-sm border border-gray-100">
            <p class="text-[10px] sm:text-xs text-gray-400 mb-1">موجود</p>
            <p class="text-xl sm:text-2xl font-bold text-emerald-600">{{ $products->where('stock', '>', 5)->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl p-3 sm:p-4 shadow-sm border border-gray-100">
            <p class="text-[10px] sm:text-xs text-gray-400 mb-1">رو به اتمام</p>
            <p class="text-xl sm:text-2xl font-bold text-amber-600">{{ $products->whereBetween('stock', [1, 5])->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl p-3 sm:p-4 shadow-sm border border-gray-100">
            <p class="text-[10px] sm:text-xs text-gray-400 mb-1">ناموجود</p>
            <p class="text-xl sm:text-2xl font-bold text-rose-600">{{ $products->where('stock', '<=', 0)->count() }}</p>
        </div>
    </div>

    {{-- ═══════ فیلترها ═══════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-3 sm:p-5">
        <form method="GET" class="space-y-3">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="جستجو..."
                           class="w-full pl-3 pr-9 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2.5 rounded-lg text-sm transition">
                    جستجو
                </button>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <select name="category_id" onchange="this.form.submit()"
                        class="w-full border border-gray-200 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه دسته‌ها</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->title }}</option>
                    @endforeach
                </select>

                <select name="is_active" onchange="this.form.submit()"
                        class="w-full border border-gray-200 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    <option value="1" @selected(request('is_active') === '1')>فعال</option>
                    <option value="0" @selected(request('is_active') === '0')>غیرفعال</option>
                </select>

                <select name="stock_status" onchange="this.form.submit()"
                        class="w-full border border-gray-200 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه موجودی‌ها</option>
                    <option value="in_stock" @selected(request('stock_status') === 'in_stock')>موجود</option>
                    <option value="low_stock" @selected(request('stock_status') === 'low_stock')>رو به اتمام</option>
                    <option value="out_of_stock" @selected(request('stock_status') === 'out_of_stock')>ناموجود</option>
                </select>

                <select name="sort" onchange="this.form.submit()"
                        class="w-full border border-gray-200 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="latest" @selected(request('sort') === 'latest')>جدیدترین</option>
                    <option value="oldest" @selected(request('sort') === 'oldest')>قدیمی‌ترین</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>قیمت ↑</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>قیمت ↓</option>
                </select>
            </div>
        </form>
    </div>

    {{-- ═══════ لیست ═══════ --}}
    @if($products->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <p class="text-gray-400 text-sm">هیچ محصولی یافت نشد.</p>
        </div>
    @else

        {{-- موبایل --}}
        <div id="products-mobile" class="lg:hidden space-y-3">
            @foreach($products as $product)
                @include('admin.products._row_mobile', ['product' => $product])
            @endforeach
        </div>

        {{-- دسکتاپ --}}
        <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 font-medium">
                        <tr>
                            <th class="px-4 py-3 text-start">#</th>
                            <th class="px-4 py-3 text-start">محصول</th>
                            <th class="px-4 py-3 text-start">SKU</th>
                            <th class="px-4 py-3 text-start">قیمت</th>
                            <th class="px-4 py-3 text-center">موجودی</th>
                            <th class="px-4 py-3 text-center">وضعیت</th>
                            <th class="px-4 py-3 text-center">عملیات</th>
                        </tr>
                    </thead>
                    <tbody id="products-desktop" class="divide-y">
                        @foreach($products as $product)
                            @include('admin.products._row_desktop', ['product' => $product])
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @endif

    {{-- صفحه‌بندی --}}
    <div>{{ $products->links() }}</div>

</div>

{{-- ═══════════════════════════════════════════
     Modal — ایجاد / ویرایش سریع
     ═══════════════════════════════════════════ --}}
<div id="product-modal" class="product-modal fixed inset-0 z-50" aria-modal="true">
    <div class="product-modal-backdrop absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
         onclick="closeProductModal()"></div>

    <div class="absolute inset-x-0 bottom-0 sm:inset-0 sm:flex sm:items-center sm:justify-center sm:p-4">
        <div class="product-modal-panel w-full sm:max-w-lg bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl max-h-[92vh] overflow-y-auto">

            {{-- هدر --}}
            <div class="sticky top-0 bg-white border-b border-gray-100 px-4 py-3 flex items-center gap-3 z-10">
                <div id="product-modal-icon"
                     class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-emerald-50 text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 id="product-modal-heading" class="font-bold text-base text-gray-800 truncate">ایجاد محصول</h2>
                    <p id="product-modal-subtitle" class="text-xs text-gray-500 mt-0.5 truncate">اطلاعات پایه را وارد کنید</p>
                </div>
                <button type="button" onclick="closeProductModal()"
                        class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors"
                        aria-label="بستن">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- فرم --}}
            <form id="product-modal-form" class="p-4 space-y-3" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="product-modal-method" value="POST">

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">عنوان <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" id="pm-title" required
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <p class="text-rose-500 text-xs mt-1 hidden" id="pm-error-title"></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">SKU <span class="text-rose-500">*</span></label>
                        <input type="text" name="sku" id="pm-sku" required dir="ltr"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                        <p class="text-rose-500 text-xs mt-1 hidden" id="pm-error-sku"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">دسته <span class="text-rose-500">*</span></label>
                        <select name="category_id" id="pm-category" required
                                class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="">انتخاب</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                            @endforeach
                        </select>
                        <p class="text-rose-500 text-xs mt-1 hidden" id="pm-error-category_id"></p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">نامک (slug)</label>
                    <input type="text" name="slug" id="pm-slug" dir="ltr"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                    <p class="text-[10px] text-gray-400 mt-1">خالی بگذارید تا خودکار ساخته شود</p>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">قیمت <span class="text-rose-500">*</span></label>
                        <input type="number" name="price" id="pm-price" required min="0" dir="ltr"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <p class="text-rose-500 text-xs mt-1 hidden" id="pm-error-price"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">تمام‌شده</label>
                        <input type="number" name="cost" id="pm-cost" min="0" dir="ltr"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">موجودی <span class="text-rose-500">*</span></label>
                        <input type="number" name="stock" id="pm-stock" required min="0" dir="ltr"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <p class="text-rose-500 text-xs mt-1 hidden" id="pm-error-stock"></p>
                    </div>
                </div>

                {{-- Toggle is_active — pill style (مثل لیست) --}}
                <div>
                    <label class="flex items-center justify-between gap-3 p-3 bg-gray-50 rounded-lg cursor-pointer active:bg-gray-100 transition">
                        <div>
                            <p class="text-sm font-medium text-gray-700">محصول فعال باشد</p>
                            <p class="text-xs text-gray-400 mt-0.5">نمایش در فروشگاه</p>
                        </div>
                        <input type="checkbox" name="is_active" value="1" id="pm-active" class="peer sr-only" checked>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition-all
                                     bg-gray-100 text-gray-500
                                     peer-checked:bg-emerald-50 peer-checked:text-emerald-700
                                     peer-focus:ring-2 peer-focus:ring-indigo-500 peer-focus:ring-offset-1">
                            <span class="peer-checked:hidden">غیرفعال</span>
                            <span class="hidden peer-checked:inline">فعال</span>
                        </span>
                    </label>
                </div>

                {{-- Thumbnail --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">تصویر شاخص</label>
                    <div class="flex items-start gap-3">
                        <div id="pm-thumb-preview"
                             class="w-16 h-16 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center flex-shrink-0 overflow-hidden text-gray-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="file" name="thumbnail" id="pm-thumb" accept="image/*"
                                   onchange="previewThumb(event)"
                                   class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-[10px] text-gray-400 mt-1">jpg, png, webp (حداکثر ۴ مگابایت)</p>
                        </div>
                    </div>
                </div>

                {{-- توضیحات --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">توضیحات</label>
                    <textarea name="description" id="pm-description" rows="4"
                              class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-y"></textarea>
                </div>

                {{-- لینک ویرایش کامل --}}
                <a id="pm-full-edit-link" href="#" class="hidden text-xs text-indigo-600 hover:text-indigo-800 flex items-center gap-1 py-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    ویرایش کامل (گالری، ویژگی‌ها، مشخصات) ←
                </a>

                {{-- دکمه‌ها --}}
                <div class="flex justify-end gap-2 pt-3 mt-1 border-t border-gray-200">
                    <button type="button" onclick="closeProductModal()"
                            class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        انصراف
                    </button>
                    <button type="submit" id="product-modal-submit"
                            class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors disabled:opacity-60">
                        ایجاد محصول
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast-container" class="fixed top-4 inset-x-4 z-[70] flex flex-col items-center gap-2 pointer-events-none"></div>

<script>
(function () {
    'use strict';

    const CSRF = '{{ csrf_token() }}';
    const BASE_URL = '{{ url('/admin/products') }}';

    let modalMode = 'create';
    let modalId = null;

    const $ = (id) => document.getElementById(id);

    /* ═══════ Modal Show/Close با انیمیشن ═══════ */
    function showModal() {
        const modal = $('product-modal');
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    window.closeProductModal = function () {
        const modal = $('product-modal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && $('product-modal').classList.contains('show')) {
            closeProductModal();
        }
    });

    /* ═══════ باز کردن مودال — ایجاد ═══════ */
    window.openCreateProduct = function () {
        modalMode = 'create';
        modalId = null;

        $('product-modal-icon').className = 'w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-emerald-50 text-emerald-600';
        $('product-modal-icon').innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>';
        $('product-modal-heading').textContent = 'ایجاد محصول جدید';
        $('product-modal-subtitle').textContent = 'اطلاعات پایه را وارد کنید';

        $('product-modal-method').value = 'POST';
        $('product-modal-submit').textContent = 'ایجاد محصول';
        $('product-modal-submit').className = 'px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors disabled:opacity-60';

        $('product-modal-form').reset();
        $('pm-active').checked = true;
        $('pm-stock').value = 0;
        $('pm-price').value = '';
        $('pm-cost').value = '';
        resetThumbPreview();
        $('pm-full-edit-link').classList.add('hidden');
        clearErrors();

        showModal();
        setTimeout(() => $('pm-title').focus(), 350);
    };

    /* ═══════ باز کردن مودال — ویرایش ═══════ */
    window.openEditProduct = async function (id) {
        try {
            const res = await fetch(`${BASE_URL}/${id}/quick-data`);
            const data = await res.json();

            modalMode = 'edit';
            modalId = id;

            $('product-modal-icon').className = 'w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-indigo-50 text-indigo-600';
            $('product-modal-icon').innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>';
            $('product-modal-heading').textContent = 'ویرایش: ' + data.title;
            $('product-modal-subtitle').textContent = 'تغییرات را اعمال کنید';

            $('product-modal-method').value = 'PUT';
            $('product-modal-submit').textContent = 'ذخیره تغییرات';
            $('product-modal-submit').className = 'px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors disabled:opacity-60';

            $('pm-title').value = data.title || '';
            $('pm-slug').value = data.slug || '';
            $('pm-sku').value = data.sku || '';
            $('pm-category').value = data.category_id || '';
            $('pm-price').value = data.price || '';
            $('pm-cost').value = data.cost || '';
            $('pm-stock').value = data.stock || 0;
            $('pm-active').checked = !!data.is_active;
            $('pm-description').value = data.description || '';

            if (data.thumbnail_url) {
                $('pm-thumb-preview').innerHTML = '<img src="' + data.thumbnail_url + '" class="w-full h-full object-cover">';
            } else {
                resetThumbPreview();
            }

            $('pm-full-edit-link').classList.remove('hidden');
            $('pm-full-edit-link').href = `${BASE_URL}/${id}/edit`;

            clearErrors();
            showModal();
        } catch (e) {
            showToast('خطا در بارگذاری اطلاعات', 'error');
        }
    };

    /* ═══════ Preview thumbnail ═══════ */
    window.previewThumb = function (event) {
        const file = event.target.files[0];
        if (!file) return;
        const preview = $('pm-thumb-preview');
        preview.innerHTML = '';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'w-full h-full object-cover';
        preview.appendChild(img);
    };

    function resetThumbPreview() {
        $('pm-thumb-preview').innerHTML = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
    }

    /* ═══════ ارسال فرم (AJAX) ═══════ */
    $('product-modal-form').addEventListener('submit', async function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        if (modalMode === 'edit') {
            formData.append('_method', 'PUT');
        }

        const url = modalMode === 'create' ? BASE_URL : `${BASE_URL}/${modalId}`;
        const submitBtn = $('product-modal-submit');
        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'در حال ذخیره...';
        clearErrors();

        try {
            const res = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
            });

            const data = await res.json().catch(() => ({}));

            if (res.status === 422 && data.errors) {
                showErrors(data.errors);
                return;
            }

            if (!res.ok || !data.success) {
                showToast(data.message || 'خطا در ذخیره', 'error');
                return;
            }

            // آپدیت لیست
            if (modalMode === 'create') {
                const mob = $('products-mobile');
                const desk = $('products-desktop');
                if (mob && data.mobile_html) mob.insertAdjacentHTML('afterbegin', data.mobile_html);
                if (desk && data.desktop_html) desk.insertAdjacentHTML('afterbegin', data.desktop_html);
            } else {
                replaceRows(data.id, data);
            }

            showToast(data.message || 'ذخیره شد', 'success');
            closeProductModal();

        } catch (err) {
            showToast('خطا در ارتباط با سرور', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });

    /* ═══════ Toggle is_active (AJAX) ═══════ */
    window.toggleProductActive = async function (btn, id) {
        const label = btn.querySelector('.toggle-label');
        const spinner = btn.querySelector('.toggle-spinner');
        btn.disabled = true;
        if (label) label.classList.add('hidden');
        if (spinner) spinner.classList.remove('hidden');

        try {
            const res = await fetch(`${BASE_URL}/${id}/toggle-active`, {
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            });
            const data = await res.json();

            if (data.success) {
                replaceRows(id, data);
            } else {
                btn.disabled = false;
                if (label) label.classList.remove('hidden');
                if (spinner) spinner.classList.add('hidden');
                showToast('خطا در تغییر وضعیت', 'error');
            }
        } catch (e) {
            btn.disabled = false;
            if (label) label.classList.remove('hidden');
            if (spinner) spinner.classList.add('hidden');
            showToast('خطا در ارتباط', 'error');
        }
    };

    /* ═══════ جایگزینی ردیف‌ها ═══════ */
    function replaceRows(id, data) {
        document.querySelectorAll(`[data-product-id="${id}"]`).forEach(el => {
            if (el.classList.contains('product-row-mobile') && data.mobile_html) {
                el.outerHTML = data.mobile_html;
            } else if (el.classList.contains('product-row-desktop') && data.desktop_html) {
                el.outerHTML = data.desktop_html;
            }
        });
    }

    /* ═══════ حذف (AJAX) ═══════ */
    window.deleteProduct = async function (id, title) {
        if (!confirm(`حذف «${title}»؟`)) return;

        try {
            const res = await fetch(`${BASE_URL}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            });
            const data = await res.json();

            if (!data.success) {
                showToast(data.message || 'خطا در حذف', 'error');
                return;
            }

            document.querySelectorAll(`[data-product-id="${id}"]`).forEach(el => {
                el.style.transition = 'opacity 0.2s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 200);
            });

            showToast(data.message || 'حذف شد', 'success');
        } catch (e) {
            showToast('خطا در ارتباط', 'error');
        }
    };

    /* ═══════ خطاها ═══════ */
    function clearErrors() {
        ['title', 'slug', 'sku', 'category_id', 'price', 'stock'].forEach(f => {
            const el = $('pm-error-' + f);
            if (el) { el.textContent = ''; el.classList.add('hidden'); }
        });
    }

    function showErrors(errors) {
        Object.keys(errors).forEach(f => {
            const el = $('pm-error-' + f);
            if (el && errors[f][0]) {
                el.textContent = errors[f][0];
                el.classList.remove('hidden');
            }
        });
    }

    /* ═══════ Toast ═══════ */
    window.showToast = function (message, type) {
        type = type || 'success';
        const container = $('toast-container');
        if (!container) return;

        const bg = type === 'error' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800';
        const icon = type === 'error'
            ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>'
            : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto flex items-center gap-2 px-4 py-3 rounded-xl border shadow-lg ' + bg + ' text-sm font-medium max-w-sm';
        toast.style.cssText = 'transform: translateY(-20px); opacity: 0; transition: all 0.25s ease;';
        toast.innerHTML = '<span class="flex-shrink-0">' + icon + '</span><span>' + message + '</span>';
        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
        });

        setTimeout(() => {
            toast.style.transform = 'translateY(-20px)';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 250);
        }, 3000);
    };
})();
</script>

@endsection
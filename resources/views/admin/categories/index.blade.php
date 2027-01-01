@extends('admin.layouts.app')

@section('title', 'مدیریت دسته‌بندی‌ها')
@section('page_title', 'دسته‌بندی‌ها')

@section('content')

<div class="max-w-3xl mx-auto space-y-4">

    {{-- ═══════ هدر ═══════ --}}
    <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
            <h1 class="text-xl font-bold text-gray-800 truncate">دسته‌بندی‌ها</h1>
            <p class="text-xs text-gray-500 mt-0.5" id="count-label">
                {{ $categories->count() }} دسته ثبت شده
            </p>
        </div>
        <button type="button" onclick="openCreateCategory()"
                class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2 rounded-lg text-sm font-medium transition-colors flex-shrink-0 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            <span>دسته جدید</span>
        </button>
    </div>

    {{-- ═══════ فیلترها ═══════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="space-y-2">
            <div class="relative">
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="جستجوی عنوان یا نامک..."
                       class="w-full pl-3 pr-9 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <select name="status" onchange="this.form.submit()"
                        class="w-full border border-gray-200 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="active"   @selected(request('status') === 'active')>فعال</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>غیرفعال</option>
                </select>

                <select name="parent_id" onchange="this.form.submit()"
                        class="w-full border border-gray-200 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه والدها</option>
                    <option value="root" @selected(request('parent_id') === 'root')>فقط اصلی‌ها</option>
                    @foreach($parents as $p)
                        <option value="{{ $p->id }}" @selected(request('parent_id') == $p->id)>{{ $p->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 bg-gray-800 hover:bg-gray-900 text-white px-3 py-2 rounded-lg text-sm transition-colors">
                    اعمال فیلتر
                </button>
                @if(request()->hasAny(['search', 'status', 'parent_id']))
                    <a href="{{ route('admin.categories.index') }}"
                       class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50">
                        پاک
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ═══════ لیست دسته‌ها ═══════ --}}
    @if($categories->isEmpty())
        <div id="empty-state" class="bg-white rounded-xl border border-gray-200 p-8 text-center">
            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <p class="text-sm text-gray-500 mb-3">
                @if(request()->hasAny(['search', 'status', 'parent_id']))
                    دسته‌ای با این فیلترها یافت نشد.
                @else
                    هنوز دسته‌بندی نساخته‌اید.
                @endif
            </p>
            @unless(request()->hasAny(['search', 'status', 'parent_id']))
                <button type="button" onclick="openCreateCategory()"
                        class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 text-sm font-medium">
                    + افزودن اولین دسته‌بندی
                </button>
            @endunless
        </div>
    @else
        <div id="categories-list" class="space-y-2">
            @foreach($categories as $category)
                @include('admin.categories._row', ['category' => $category])
            @endforeach
        </div>
    @endif

</div>

{{-- ═══════════════════════════════════════════
     Modal — ایجاد / ویرایش
     ═══════════════════════════════════════════ --}}
<div id="category-modal" class="fixed inset-0 z-50 hidden" aria-modal="true">
    <div id="category-modal-backdrop" class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"></div>

    <div class="absolute inset-x-0 bottom-0 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl max-h-[92vh] overflow-y-auto">

        {{-- هدر modal — رنگ و آیکن بر اساس mode --}}
        <div id="category-modal-header" class="sticky top-0 bg-white border-b border-gray-100 px-4 py-3 flex items-center gap-3 z-10">
            <div id="category-modal-icon"
                 class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-emerald-50 text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h2 id="category-modal-title" class="font-bold text-base text-gray-800 truncate">
                    ایجاد دسته‌بندی جدید
                </h2>
                <p id="category-modal-subtitle" class="text-xs text-gray-500 mt-0.5 truncate">
                    اطلاعات دسته‌بندی را وارد کنید
                </p>
            </div>
            <button type="button" onclick="closeCategoryModal()"
                    class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors"
                    aria-label="بستن">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- فرم --}}
        <form id="category-form" class="p-4 space-y-3">
            @csrf
            <input type="hidden" id="category-form-method" value="POST">

            {{-- عنوان --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">
                    عنوان <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" id="category-form-title" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                <p class="text-rose-500 text-xs mt-1 hidden" id="error-title"></p>
            </div>

            {{-- نامک --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">نامک (slug)</label>
                <input type="text" name="slug" id="category-form-slug" dir="ltr"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                <p class="text-[10px] text-gray-400 mt-1">خالی بگذارید تا خودکار ساخته شود</p>
                <p class="text-rose-500 text-xs mt-1 hidden" id="error-slug"></p>
            </div>

            {{-- والد --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">دسته والد</label>
                <select name="parent_id" id="category-form-parent"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">بدون والد (دسته اصلی)</option>
                    @foreach($parents as $p)
                        <option value="{{ $p->id }}">{{ $p->title }}</option>
                    @endforeach
                </select>
                <p class="text-rose-500 text-xs mt-1 hidden" id="error-parent_id"></p>
            </div>

            {{-- ترتیب + فعال --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">ترتیب</label>
                    <input type="number" name="order" id="category-form-order" min="0" value="0"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div class="flex items-end pb-1.5">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" id="category-form-active" value="1" checked
                               class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="text-sm text-gray-700">فعال</span>
                    </label>
                </div>
            </div>

            {{-- آیکون --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">آیکون</label>
                <div class="flex items-start gap-3">
                    <div id="category-form-icon-preview"
                         class="w-16 h-16 rounded-lg bg-gray-50 border border-gray-200 flex items-center justify-center flex-shrink-0 overflow-hidden text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <input type="file" name="icon" id="category-form-icon" accept="image/*"
                               onchange="previewIcon(event)"
                               class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="text-[10px] text-gray-400 mt-1">jpg, png, webp (حداکثر ۲ مگابایت)</p>

                        <label id="remove-icon-wrapper" class="flex items-center gap-1.5 mt-1.5 text-[11px] text-gray-500 cursor-pointer select-none hidden">
                            <input type="checkbox" name="remove_icon" value="1"
                                   class="w-3.5 h-3.5 rounded border-gray-300 text-rose-500 focus:ring-rose-500">
                            حذف آیکون فعلی
                        </label>

                        <p class="text-rose-500 text-xs mt-1 hidden" id="error-icon"></p>
                    </div>
                </div>
            </div>

            {{-- دکمه‌ها --}}
            <div class="flex justify-end gap-2 pt-3 mt-1 border-t border-gray-200">
                <button type="button" onclick="closeCategoryModal()"
                        class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    انصراف
                </button>
                <button type="submit" id="category-form-submit"
                        class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors">
                    ایجاد دسته‌بندی
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════ Toast ═══════ --}}
<div id="toast-container" class="fixed top-4 inset-x-4 z-[70] flex flex-col items-center gap-2 pointer-events-none"></div>

<script>
(function () {
    'use strict';

    var CSRF = '{{ csrf_token() }}';
    var BASE_URL = '{{ url('/admin/categories') }}';

    var currentMode = 'create';   // 'create' | 'edit'
    var currentId = null;

    var $ = function (id) { return document.getElementById(id); };

    /* ═══════ Modal: باز کردن در حالت ایجاد ═══════ */
    window.openCreateCategory = function () {
        currentMode = 'create';
        currentId = null;

        var header = $('category-modal-header');
        var icon   = $('category-modal-icon');

        // رنگ و آیکن سبز/فیروزه‌ای برای ایجاد
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-emerald-50 text-emerald-600';
        icon.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>';

        $('category-modal-title').textContent = 'ایجاد دسته‌بندی جدید';
        $('category-modal-subtitle').textContent = 'اطلاعات دسته‌بندی را وارد کنید';

        $('category-form-method').value = 'POST';
        $('category-form-submit').textContent = 'ایجاد دسته‌بندی';
        $('category-form-submit').className = 'px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors';

        // reset
        $('category-form').reset();
        $('category-form-active').checked = true;
        $('category-form-order').value = 0;
        $('category-form-icon-preview').innerHTML = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
        $('remove-icon-wrapper').classList.add('hidden');

        clearErrors();
        showModal();

        setTimeout(function () { $('category-form-title').focus(); }, 300);
    };

    /* ═══════ Modal: باز کردن در حالت ویرایش ═══════ */
    window.editCategory = function (id) {
        var row = document.querySelector('[data-category-id="' + id + '"]');
        if (!row) return;

        currentMode = 'edit';
        currentId = id;

        var title    = row.dataset.title;
        var slug     = row.dataset.slug;
        var parentId = row.dataset.parentId;
        var order    = row.dataset.order;
        var active   = row.dataset.active === '1';
        var iconUrl  = row.dataset.iconUrl;

        var icon = $('category-modal-icon');
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-indigo-50 text-indigo-600';
        icon.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>';

        $('category-modal-title').textContent = 'ویرایش: ' + title;
        $('category-modal-subtitle').textContent = 'تغییرات را اعمال کنید';

        $('category-form-method').value = 'PUT';
        $('category-form-submit').textContent = 'ذخیره تغییرات';
        $('category-form-submit').className = 'px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors';

        $('category-form-title').value  = title;
        $('category-form-slug').value   = slug;
        $('category-form-parent').value = parentId || '';
        $('category-form-order').value  = order || 0;
        $('category-form-active').checked = active;
        $('category-form-icon').value   = '';

        if (iconUrl) {
            $('category-form-icon-preview').innerHTML = '<img src="' + iconUrl + '" class="w-full h-full object-cover">';
            $('remove-icon-wrapper').classList.remove('hidden');
        } else {
            $('category-form-icon-preview').innerHTML = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
            $('remove-icon-wrapper').classList.add('hidden');
        }

        clearErrors();
        showModal();
    };

    /* ═══════ Modal: باز/بسته ═══════ */
    function showModal() {
        $('category-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    window.closeCategoryModal = function () {
        $('category-modal').classList.add('hidden');
        document.body.style.overflow = '';
    };

    $('category-modal-backdrop').addEventListener('click', closeCategoryModal);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !$('category-modal').classList.contains('hidden')) {
            closeCategoryModal();
        }
    });

    /* ═══════ ارسال فرم (AJAX) ═══════ */
    $('category-form').addEventListener('submit', async function (e) {
        e.preventDefault();

        var formData = new FormData(this);
        if (currentMode === 'edit') {
            formData.append('_method', 'PUT');
        }

        var url = currentMode === 'create'
            ? BASE_URL
            : BASE_URL + '/' + currentId;

        var submitBtn = $('category-form-submit');
        var originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'در حال ذخیره...';

        clearErrors();

        try {
            var res = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
            });

            var data = await res.json().catch(function () { return {}; });

            if (res.status === 422 && data.errors) {
                showErrors(data.errors);
                return;
            }

            if (!res.ok || !data.success) {
                showToast(data.message || 'خطا در ذخیره', 'error');
                return;
            }

            // موفق → آپدیت DOM
            updateList(data);
            showToast(data.message || 'ذخیره شد', 'success');
            closeCategoryModal();

        } catch (err) {
            showToast('خطا در ارتباط با سرور', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });

    /* ═══════ حذف (AJAX) ═══════ */
    window.deleteCategory = async function (id, title) {
        if (!confirm('حذف «' + title + '»؟')) return;

        try {
            var res = await fetch(BASE_URL + '/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
            });

            var data = await res.json().catch(function () { return {}; });

            if (!res.ok || !data.success) {
                showToast(data.message || 'خطا در حذف', 'error');
                return;
            }

            var row = document.querySelector('[data-category-id="' + id + '"]');
            if (row) {
                row.style.transition = 'opacity 0.2s';
                row.style.opacity = '0';
                setTimeout(function () {
                    row.remove();
                    updateCount(-1);
                    checkEmpty();
                }, 200);
            }

            showToast(data.message || 'حذف شد', 'success');

        } catch (err) {
            showToast('خطا در حذف', 'error');
        }
    };

    /* ═══════ به‌روزرسانی لیست ═══════ */
    function updateList(data) {
        var list = $('categories-list');

        if (currentMode === 'create') {
            var empty = $('empty-state');
            if (empty) empty.remove();

            if (!list) {
                // اگر لیست وجود ندارد (اولین آیتم)، یک container بساز
                var container = document.createElement('div');
                container.id = 'categories-list';
                container.className = 'space-y-2';
                container.innerHTML = data.html;
                document.querySelector('.max-w-3xl').appendChild(container);
            } else {
                list.insertAdjacentHTML('afterbegin', data.html);
            }
            updateCount(+1);

        } else {
            // جایگزینی ردیف ویرایش‌شده
            var oldRow = document.querySelector('[data-category-id="' + data.id + '"]');
            if (oldRow && data.html) {
                oldRow.outerHTML = data.html;
            }
        }
    }

    /* ═══════ شمارنده ═══════ */
    function updateCount(delta) {
        var label = $('count-label');
        if (!label) return;
        var match = label.textContent.match(/(\d+)/);
        if (!match) return;
        var current = parseInt(match[1], 10) + delta;
        label.textContent = current + ' دسته ثبت شده';
    }

    /* ═══════ حالت خالی ═══════ */
    function checkEmpty() {
        var list = $('categories-list');
        if (list && list.children.length === 0) {
            list.remove();
            var empty = document.createElement('div');
            empty.id = 'empty-state';
            empty.className = 'bg-white rounded-xl border border-gray-200 p-8 text-center';
            empty.innerHTML = '<p class="text-sm text-gray-500 mb-3">هنوز دسته‌بندی نساخته‌اید.</p>'
                + '<button type="button" onclick="openCreateCategory()" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 text-sm font-medium">'
                + '+ افزودن اولین دسته‌بندی</button>';
            document.querySelector('.max-w-3xl').appendChild(empty);
        }
    }

    /* ═══════ پیش‌نمایش آیکون ═══════ */
    window.previewIcon = function (event) {
        var file = event.target.files[0];
        if (!file) return;
        var preview = $('category-form-icon-preview');
        preview.innerHTML = '';
        var img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'w-full h-full object-cover';
        preview.appendChild(img);
        $('remove-icon-wrapper').classList.add('hidden');
    };

    /* ═══════ نمایش خطاها ═══════ */
    function clearErrors() {
        ['title', 'slug', 'parent_id', 'icon'].forEach(function (field) {
            var el = $('error-' + field);
            if (el) {
                el.textContent = '';
                el.classList.add('hidden');
            }
        });
    }

    function showErrors(errors) {
        Object.keys(errors).forEach(function (field) {
            var el = $('error-' + field);
            if (el && errors[field][0]) {
                el.textContent = errors[field][0];
                el.classList.remove('hidden');
            }
        });
    }

    /* ═══════ Toast ═══════ */
    window.showToast = function (message, type) {
        type = type || 'success';
        var container = $('toast-container');
        if (!container) return;

        var bg = type === 'error' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800';
        var icon = type === 'error'
            ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>'
            : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';

        var toast = document.createElement('div');
        toast.className = 'pointer-events-auto flex items-center gap-2 px-4 py-3 rounded-xl border shadow-lg ' + bg + ' text-sm font-medium max-w-sm';
        toast.style.cssText = 'transform: translateY(-20px); opacity: 0; transition: all 0.25s ease;';
        toast.innerHTML = '<span class="flex-shrink-0">' + icon + '</span><span>' + message + '</span>';

        container.appendChild(toast);

        // انیمیشن ورود
        requestAnimationFrame(function () {
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
        });

        // حذف بعد از ۳ ثانیه
        setTimeout(function () {
            toast.style.transform = 'translateY(-20px)';
            toast.style.opacity = '0';
            setTimeout(function () { toast.remove(); }, 250);
        }, 3000);
    };

    /* ═══════ Auto-open از URL ═══════ */
    document.addEventListener('DOMContentLoaded', function () {
        var params = new URLSearchParams(window.location.search);
        if (params.get('new') === '1') {
            openCreateCategory();
            var u = new URL(window.location);
            u.searchParams.delete('new');
            window.history.replaceState({}, '', u);
        }
    });
})();
</script>

@endsection
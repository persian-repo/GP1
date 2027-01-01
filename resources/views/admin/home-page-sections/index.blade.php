@extends('admin.layouts.app')

@php
    $page         = $page ?? 'home';
    $routePrefix  = $page === 'blog' ? 'admin.blog-sections' : 'admin.home-page-sections';
    $pageTitle    = $page === 'blog' ? 'مجله' : 'صفحه اصلی';
    $viewUrl      = $page === 'blog' ? route('blog.index') : route('home');
    $baseUrl      = url('/admin/' . ($page === 'blog' ? 'blog-sections' : 'home-page-sections'));

    // نگاشت آیکن و برچسب برای هر نوع سکشن
    $typeMeta = [
        'hero_slider'    => ['icon' => '🖼',  'label' => 'هیرو اسلایدر'],
        'banner'         => ['icon' => '🎨',  'label' => 'بنرها'],
        'category_grid'  => ['icon' => '📂',  'label' => 'دسته‌بندی‌ها'],
        'product_slider' => ['icon' => '🛍',  'label' => 'محصولات'],
        'post_slider'    => ['icon' => '📝',  'label' => 'مقالات'],
        'featured_posts' => ['icon' => '⭐',  'label' => 'مقالات ویژه'],
        'posts_list'     => ['icon' => '📚',  'label' => 'لیست مقالات'],
        'popular_posts'  => ['icon' => '🔥',  'label' => 'پربازدیدترین'],
        'newsletter'     => ['icon' => '✉',   'label' => 'خبرنامه'],
        'custom_html'    => ['icon' => '</>', 'label' => 'HTML سفارشی'],
    ];
@endphp

@section('title', 'مدیریت ' . $pageTitle)
@section('page_title', $pageTitle)

@section('content')

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<style>
    .builder-section {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .builder-section:hover { border-color: #d1d5db; }
    .builder-section.is-open {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.08);
    }
    .builder-section.is-dragging { opacity: 0.4; }
    .builder-section.is-chosen { background: #eef2ff; }

    .drag-handle {
        cursor: grab;
        color: #9ca3af;
        padding: 0.25rem 0.5rem;
        font-size: 1.1rem;
        line-height: 1;
        user-select: none;
        transition: color 0.15s;
    }
    .drag-handle:hover { color: #6366f1; }
    .drag-handle:active { cursor: grabbing; }

    .editor-body { padding: 1rem 1.25rem 1.25rem; border-top: 1px solid #e5e7eb; background: #f9fafb; }

    .item-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0.85rem;
        margin-bottom: 0.75rem;
    }
    .item-card:last-child { margin-bottom: 0; }

    .field-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 500;
        color: #4b5563;
        margin-bottom: 0.3rem;
    }
    .field-input {
        width: 100%;
        padding: 0.55rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.86rem;
        font-family: inherit;
        background: #fff;
        color: #111827;
        transition: border-color 0.15s;
    }
    .field-input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .image-uploader {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem;
        border: 1px dashed #d1d5db;
        border-radius: 8px;
        cursor: pointer;
        background: #fff;
        transition: border-color 0.15s, background 0.15s;
        min-height: 64px;
    }
    .image-uploader:hover { border-color: #6366f1; background: #f5f7ff; }
    .image-uploader img {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 6px;
        flex-shrink: 0;
    }
    .image-uploader .placeholder {
        flex: 1;
        text-align: center;
        font-size: 0.75rem;
        color: #9ca3af;
    }
    .image-uploader input[type="file"] { display: none; }

    .type-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        margin-top: 4px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        z-index: 20;
        min-width: 220px;
        padding: 0.4rem;
    }
    .type-dropdown button {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        width: 100%;
        padding: 0.6rem 0.75rem;
        text-align: right;
        border: 0;
        background: none;
        border-radius: 6px;
        font-size: 0.88rem;
        cursor: pointer;
        color: #374151;
        font-family: inherit;
    }
    .type-dropdown button:hover { background: #f3f4f6; }

    .save-status {
        font-size: 0.75rem;
        margin-right: 0.5rem;
    }

    @media (max-width: 640px) {
        .editor-body { padding: 0.85rem; }
        .item-card { padding: 0.7rem; }
    }
</style>

<div class="max-w-4xl mx-auto space-y-4">

    {{-- ═══════ هدر ═══════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-2">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $pageTitle }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                سکشن‌های {{ $pageTitle }} را جابه‌جا، ویرایش یا حذف کنید. تغییرات بلافاصله روی سایت اعمال می‌شود.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ $viewUrl }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">
                مشاهده صفحه ↗
            </a>

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = !open"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    سکشن جدید
                </button>

                <div x-show="open" x-cloak x-transition class="type-dropdown" style="display:none;">
                    @foreach($availableTypes as $type)
                        @php $meta = $typeMeta[$type] ?? ['icon' => '▪', 'label' => $type]; @endphp
                        <button type="button" onclick="addSection('{{ $type }}')">
                            <span style="font-size: 1.1rem; width: 1.4rem; text-align: center;">{{ $meta['icon'] }}</span>
                            {{ $meta['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════ لیست سکشن‌ها ═══════ --}}
    @if($sections->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6z"/></svg>
            <p class="text-gray-500 mb-4">هنوز سکشنی نساخته‌اید.</p>
            <p class="text-xs text-gray-400">از دکمه «سکشن جدید» شروع کنید.</p>
        </div>
    @else
        <div id="sections-list" class="space-y-3">
            @foreach($sections as $section)
                @include('admin.home-page-sections._card', [
                    'section'    => $section,
                    'categories' => $categories,
                ])
            @endforeach
        </div>
    @endif

    <div id="global-status" class="text-center text-xs text-gray-400 h-5 mt-2"></div>

</div>

<script>
(function () {
    'use strict';

    const CSRF = '{{ csrf_token() }}';
    const URL_BASE = '{{ $baseUrl }}';

    /* ═══════════════════════════════════════════
       Drag & Drop
       ═══════════════════════════════════════════ */
    const list = document.getElementById('sections-list');
    if (list) {
        Sortable.create(list, {
            handle: '.drag-handle',
            animation: 180,
            ghostClass: 'is-dragging',
            chosenClass: 'is-chosen',
            onEnd: persistOrder,
        });
    }

    async function persistOrder() {
        const cards = list.querySelectorAll('[data-section-id]');
        const payload = [];

        cards.forEach((card, index) => {
            const order = index + 1;
            const numEl = card.querySelector('.sort-order-value');
            if (numEl) numEl.textContent = order;
            payload.push({ id: parseInt(card.dataset.sectionId, 10), sort_order: order });
        });

        showStatus('در حال ذخیره ترتیب...');
        try {
            const res = await fetch(`${URL_BASE}/reorder`, {
                method: 'POST',
                headers: jsonHeaders(),
                body: JSON.stringify({ sections: payload }),
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            showStatus('✓ ترتیب ذخیره شد', 'emerald');
        } catch (e) {
            showStatus('خطا در ذخیره ترتیب', 'rose');
        }
    }

    /* ═══════════════════════════════════════════
       ساخت سکشن جدید
       ═══════════════════════════════════════════ */
    window.addSection = async function (type) {
        try {
            const res = await fetch(URL_BASE, {
                method: 'POST',
                headers: jsonHeaders(),
                body: JSON.stringify({ type }),
            });
            const json = await res.json();
            if (json.success) {
                window.location.href = `${URL_BASE}?focus=${json.id}`;
            } else {
                alert(json.message || 'خطا در ساخت سکشن');
            }
        } catch (e) {
            alert('خطا در ساخت سکشن');
        }
    };

    /* ═══════════════════════════════════════════
       باز/بسته کردن ادیتور
       ═══════════════════════════════════════════ */
    window.toggleExpand = function (id) {
        const card = document.querySelector(`[data-section-id="${id}"]`);
        if (!card) return;
        const body = card.querySelector('.editor-body');
        const isOpen = card.classList.toggle('is-open');
        body.hidden = !isOpen;

        const btn = card.querySelector('.btn-expand');
        if (btn) btn.textContent = isOpen ? 'بستن' : 'ویرایش';
    };

    /* ═══════════════════════════════════════════
       ذخیره کل یک سکشن
       ═══════════════════════════════════════════ */
    window.saveSection = async function (id) {
        const card = document.querySelector(`[data-section-id="${id}"]`);
        if (!card) return;

        const data = {};

        // فیلدهای عددی که باید به int تبدیل شوند
        const intFields = ['limit', 'category_id', 'parent_id', 'per_page'];

        card.querySelectorAll('[data-field]').forEach(el => {
            let value = el.type === 'checkbox' ? el.checked : el.value;

            // فیلدهای دیتای nested مثل slides.0.title → در setNested می‌روند
            if (intFields.includes(el.dataset.field)) {
                value = value === '' || value === null ? null : parseInt(value, 10);
            }
            setNested(data, el.dataset.field, value);
        });

        // اطمینان از وجود آرایه برای types چندآیتمی
        const sectionType = card.dataset.type;
        if (sectionType === 'hero_slider' && !Array.isArray(data.slides)) {
            data.slides = data.slides ? [data.slides] : [];
        }
        if (sectionType === 'banner' && !Array.isArray(data.banners)) {
            data.banners = data.banners ? [data.banners] : [];
        }

        const payload = {
            title:     card.querySelector('.title-input').value.trim(),
            is_active: card.querySelector('.active-toggle').checked,
            starts_at: card.querySelector('[data-schedule="starts_at"]')?.value || null,
            ends_at:   card.querySelector('[data-schedule="ends_at"]')?.value   || null,
            data:      data,
        };

        const statusEl = card.querySelector('.save-status');
        setStatus(statusEl, 'در حال ذخیره...');

        try {
            const res = await fetch(`${URL_BASE}/${id}`, {
                method: 'PATCH',
                headers: jsonHeaders(),
                body: JSON.stringify(payload),
            });
            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                throw new Error(err.message || 'خطا در ذخیره');
            }
            setStatus(statusEl, '✓ ذخیره شد', 'emerald');
            setTimeout(() => setStatus(statusEl, ''), 2500);
        } catch (e) {
            setStatus(statusEl, '✕ ' + (e.message || 'خطا'), 'rose');
        }
    };

    /* ═══════════════════════════════════════════
       روشن/خاموش سریع
       ═══════════════════════════════════════════ */
    window.toggleActive = async function (id, isActive) {
        try {
            await fetch(`${URL_BASE}/${id}/quick-toggle`, {
                method: 'POST',
                headers: jsonHeaders(),
                body: JSON.stringify({ is_active: isActive }),
            });
        } catch (e) {
            console.error(e);
        }
    };

    /* ═══════════════════════════════════════════
       آپلود تصویر
       ═══════════════════════════════════════════ */
    window.pickImage = function (wrapper) {
        const input = wrapper.querySelector('input[type="file"]');
        input.click();
    };

    window.handleImageUpload = async function (input) {
        const wrapper = input.closest('.image-uploader');
        const card = wrapper.closest('[data-section-id]');
        if (!card) return;

        const file = input.files[0];
        if (!file) return;

        const sectionId = card.dataset.sectionId;

        const form = new FormData();
        form.append('image', file);

        wrapper.style.opacity = '0.5';

        try {
            const res = await fetch(`${URL_BASE}/${sectionId}/upload`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                body: form,
            });
            const json = await res.json();
            if (!json.success) throw new Error('Upload failed');

            const hidden = wrapper.querySelector('input[type="hidden"][data-field]');
            if (hidden) hidden.value = json.path;

            let img = wrapper.querySelector('img');
            if (!img) {
                img = document.createElement('img');
                wrapper.insertBefore(img, wrapper.querySelector('.placeholder'));
                const ph = wrapper.querySelector('.placeholder');
                if (ph) ph.remove();
            }
            img.src = json.url;

        } catch (e) {
            alert('خطا در آپلود تصویر');
        } finally {
            wrapper.style.opacity = '1';
        }
    };

    /* ═══════════════════════════════════════════
       مدیریت آیتم‌ها (اسلاید/بنر)
       ═══════════════════════════════════════════ */
    window.addSlide = function (btn, type) {
        const section = btn.closest('[data-section-id]');
        if (!section) return;

        const container = section.querySelector('[data-items-container]');
        if (!container) {
            console.error('items container not found');
            return;
        }

        const index = container.querySelectorAll('[data-item]').length;
        container.insertAdjacentHTML('beforeend', renderSlideTemplate(type, index));

        updateItemCount(section, container, type);
    };

    window.removeItem = function (btn, type) {
        const item = btn.closest('[data-item]');
        const container = btn.closest('[data-items-container]');

        if (item) item.remove();

        if (container) {
            reindexItems(container, type);
            updateItemCount(container.closest('[data-section-id]'), container, type);
        }
    };

    function updateItemCount(section, container, type) {
        if (!section || !container) return;

        const count = container.querySelectorAll('[data-item]').length;
        const labels = { slides: 'اسلایدها', banners: 'بنرها' };
        const label = labels[type] || type;

        const spans = section.querySelectorAll('.editor-body span');
        spans.forEach(span => {
            if (span.textContent.trim().startsWith(label)) {
                span.textContent = `${label} (${count})`;
            }
        });
    }

    function reindexItems(container, type) {
        const items = container.querySelectorAll('[data-item]');
        items.forEach((item, i) => {
            item.querySelectorAll('[data-field]').forEach(el => {
                el.dataset.field = el.dataset.field.replace(
                    new RegExp(`${type}\\.\\d+\\.`),
                    `${type}.${i}.`
                );
            });
        });
    }

    function renderSlideTemplate(type, index) {
        if (type === 'banners') {
            return `
                <div class="item-card" data-item>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                        <div>
                            <label class="field-label">تصویر بنر</label>
                            <div class="image-uploader" onclick="pickImage(this)">
                                <span class="placeholder">📷 انتخاب تصویر</span>
                                <input type="hidden" data-field="banners.${index}.image" value="">
                                <input type="file" accept="image/*" onchange="handleImageUpload(this)">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <input class="field-input" placeholder="عنوان بنر" data-field="banners.${index}.title" value="">
                            <input class="field-input" placeholder="توضیح کوتاه" data-field="banners.${index}.subtitle" value="">
                            <input class="field-input" placeholder="لینک" data-field="banners.${index}.link" value="" dir="ltr">
                        </div>
                    </div>
                    <button type="button" onclick="removeItem(this, 'banners')" class="text-xs text-rose-600 hover:text-rose-800">حذف بنر</button>
                </div>
            `;
        }

        return `
            <div class="item-card" data-item>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="field-label">تصویر پس‌زمینه</label>
                        <div class="image-uploader" onclick="pickImage(this)">
                            <span class="placeholder">📷 انتخاب تصویر</span>
                            <input type="hidden" data-field="slides.${index}.bg_image" value="">
                            <input type="file" accept="image/*" onchange="handleImageUpload(this)">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <input class="field-input" placeholder="عنوان اصلی" data-field="slides.${index}.title" value="">
                        <input class="field-input" placeholder="توضیح" data-field="slides.${index}.description" value="">
                        <div class="grid grid-cols-2 gap-2">
                            <input class="field-input" placeholder="متن دکمه" data-field="slides.${index}.button_text" value="">
                            <input class="field-input" placeholder="لینک" data-field="slides.${index}.button_link" value="" dir="ltr">
                        </div>
                    </div>
                </div>
                <button type="button" onclick="removeItem(this, 'slides')" class="text-xs text-rose-600 hover:text-rose-800">حذف اسلاید</button>
            </div>
        `;
    }

    /* ═══════════════════════════════════════════
       حذف / کپی
       ═══════════════════════════════════════════ */
    window.deleteSection = async function (id) {
        if (!confirm('این سکشن حذف شود؟')) return;
        try {
            const res = await fetch(`${URL_BASE}/${id}`, {
                method: 'DELETE',
                headers: jsonHeaders(),
            });
            if (res.ok) {
                document.querySelector(`[data-section-id="${id}"]`)?.remove();
            }
        } catch (e) {
            alert('خطا در حذف');
        }
    };

    window.duplicateSection = async function (id) {
        try {
            const res = await fetch(`${URL_BASE}/${id}/duplicate`, {
                method: 'POST',
                headers: jsonHeaders(),
            });
            const json = await res.json();
            if (json.success) {
                window.location.href = `${URL_BASE}?focus=${json.id}`;
            }
        } catch (e) {
            alert('خطا در کپی');
        }
    };

    /* ═══════════════════════════════════════════
       Auto-expand from ?focus
       ═══════════════════════════════════════════ */
    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const focus = params.get('focus');
        if (focus) {
            const card = document.querySelector(`[data-section-id="${focus}"]`);
            if (card) {
                card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (!card.classList.contains('is-open')) {
                    toggleExpand(parseInt(focus, 10));
                }
            }
        }
    });

    /* ═══════════════════════════════════════════
       Helpers
       ═══════════════════════════════════════════ */
    function jsonHeaders() {
        return {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json',
        };
    }

    function setNested(obj, path, value) {
        const parts = path.split('.');
        let cur = obj;
        parts.forEach((p, i) => {
            if (i === parts.length - 1) {
                cur[p] = value;
            } else {
                const next = parts[i + 1];
                const isArray = /^\d+$/.test(next);
                if (!cur[p]) cur[p] = isArray ? [] : {};
                cur = cur[p];
            }
        });
    }

    function setStatus(el, text, color) {
        if (!el) return;
        el.textContent = text;
        el.className = 'save-status ' + (color === 'emerald' ? 'text-emerald-600' : color === 'rose' ? 'text-rose-600' : 'text-gray-500');
    }

    function showStatus(text, color) {
        const el = document.getElementById('global-status');
        if (!el) return;
        el.textContent = text;
        el.className = 'text-center text-xs h-5 mt-2 ' + (color === 'emerald' ? 'text-emerald-600' : color === 'rose' ? 'text-rose-600' : 'text-gray-400');
        if (color) setTimeout(() => { el.textContent = ''; }, 2500);
    }
})();
</script>

@endsection
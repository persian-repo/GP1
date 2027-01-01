@extends('admin.layouts.app')

@section('title', 'مدیریت نوشته‌ها')
@section('page_title', 'نوشته‌ها')

@section('content')

<style>
    /* ─── Content Editor Toolbar ─── */
    .content-editor {
        border-radius: 8px;
        overflow: hidden;
    }
    .editor-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        padding: 0.5rem;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-bottom: 0;
        border-radius: 8px 8px 0 0;
    }
    .tb-btn {
        padding: 0.35rem 0.6rem;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        font-size: 0.8rem;
        font-family: inherit;
        cursor: pointer;
        color: #374151;
        transition: background 0.15s, border-color 0.15s, transform 0.1s;
        min-width: 32px;
        line-height: 1.4;
    }
    .tb-btn:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: #4338ca;
    }
    .tb-btn:active { transform: scale(0.94); }
    .tb-divider {
        width: 1px;
        background: #e5e7eb;
        margin: 0 0.15rem;
        align-self: stretch;
    }
    .content-editor textarea {
        border-radius: 0 0 8px 8px !important;
        border-top: 1px solid #e5e7eb;
    }
    @media (max-width: 640px) {
        .editor-toolbar { padding: 0.4rem; }
        .tb-btn { padding: 0.3rem 0.5rem; font-size: 0.75rem; min-width: 28px; }
    }
    .post-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .post-card:hover { border-color: #d1d5db; }
    .post-card.is-open {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.08);
    }
    .post-card-body {
        padding: 1rem 1.25rem 1.25rem;
        border-top: 1px solid #e5e7eb;
        background: #f9fafb;
    }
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
    .chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.75rem;
        background: #f3f4f6;
        border-radius: 999px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: background 0.15s;
    }
    .chip:hover { background: #e5e7eb; }
    .chip input { margin: 0; }
    .chip.checked { background: #eef2ff; color: #4f46e5; font-weight: 500; }
    .thumbnail-preview {
        width: 88px; height: 88px;
        border-radius: 10px;
        background: #f3f4f6;
        overflow: hidden;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
    }
    .thumbnail-preview img {
        width: 100%; height: 100%;
        object-fit: cover;
    }
</style>

<div class="space-y-6">

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">کل نوشته‌ها</p>
                <p class="text-2xl font-bold text-gray-800">{{ $posts->total() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7"/></svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">منتشر شده (این صفحه)</p>
                <p class="text-2xl font-bold text-emerald-600">{{ $posts->where('status', 'published')->count() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">پیش‌نویس (این صفحه)</p>
                <p class="text-2xl font-bold text-amber-600">{{ $posts->where('status', 'draft')->count() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/></svg>
            </div>
        </div>
    </div>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">نوشته‌ها</h1>
            <p class="text-sm text-gray-500 mt-1">مدیریت مقالات و محتوای سایت</p>
        </div>
        <button type="button" onclick="openNewCard()"
                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            نوشته جدید
        </button>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 lg:p-6">
        <form method="GET" class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجوی عنوان یا slug..."
                           class="w-full pl-4 pr-10 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2.5 rounded-xl text-sm">جستجو</button>
                @if(request()->hasAny(['search', 'status', 'category_id']))
                    <a href="{{ route('admin.posts.index') }}" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50">پاک کردن</a>
                @endif
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">وضعیت</label>
                    <select name="status" onchange="this.form.submit()" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                        <option value="">همه</option>
                        <option value="published" @selected(request('status') === 'published')>منتشر شده</option>
                        <option value="draft" @selected(request('status') === 'draft')>پیش‌نویس</option>
                        <option value="scheduled" @selected(request('status') === 'scheduled')>زمان‌بندی شده</option>
                    </select>
                </div>
                @if(isset($categories) && $categories->isNotEmpty())
                <div>
                    <label class="block text-xs text-gray-500 mb-1">دسته‌بندی</label>
                    <select name="category_id" onchange="this.form.submit()" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                        <option value="">همه</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
        </form>
    </div>

    {{-- New post card --}}
    <div id="new-post-card" class="hidden">
        @include('admin.posts._card', [
            'post'       => null,
            'isNew'      => true,
            'categories' => $categories,
            'tags'       => $tags,
            'products'   => $products,
        ])
    </div>

    {{-- Posts list --}}
    @if($posts->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7"/></svg>
            <p class="text-gray-500 mb-4">هنوز نوشته‌ای نساخته‌اید.</p>
            <button type="button" onclick="openNewCard()" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                + اولین نوشته را بسازید
            </button>
        </div>
    @else
        <div id="posts-list" class="space-y-3">
            @foreach($posts as $post)
                @include('admin.posts._card', [
                    'post'       => $post,
                    'isNew'      => false,
                    'categories' => $categories,
                    'tags'       => $tags,
                    'products'   => $products,
                ])
            @endforeach
        </div>

        <div class="mt-6">
            {{ $posts->withQueryString()->links() }}
        </div>
    @endif

</div>

<script>
        /* ═══════════════════════════════════════════
       Content Editor Toolbar
       ═══════════════════════════════════════════ */

    function getEditorContext(btn) {
        const editor = btn.closest('.content-editor');
        if (!editor) return null;
        const textarea = editor.querySelector('textarea[name="content"]');
        return { editor, textarea };
    }

    function insertAtCursor(textarea, text) {
        const pos = textarea.selectionStart;
        const before = textarea.value.substring(0, pos);
        const after = textarea.value.substring(pos);
        textarea.value = before + text + after;
        textarea.focus();
        textarea.setSelectionRange(pos + text.length, pos + text.length);
        textarea.dispatchEvent(new Event('input'));
    }

    function wrapSelection(textarea, beforeTag, afterTag) {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selected = textarea.value.substring(start, end);
        const beforeText = textarea.value.substring(0, start);
        const afterText = textarea.value.substring(end);

        const newText = beforeTag + selected + afterTag;
        textarea.value = beforeText + newText + afterText;
        textarea.focus();
        textarea.setSelectionRange(
            start + beforeTag.length,
            start + beforeTag.length + selected.length
        );
        textarea.dispatchEvent(new Event('input'));
    }

    window.tbWrap = function (btn, beforeTag, afterTag) {
        const ctx = getEditorContext(btn);
        if (!ctx) return;
        wrapSelection(ctx.textarea, beforeTag, afterTag);
    };

    window.tbInsert = function (btn, text) {
        const ctx = getEditorContext(btn);
        if (!ctx) return;
        insertAtCursor(ctx.textarea, text);
    };

    window.tbList = function (btn, type) {
        const ctx = getEditorContext(btn);
        if (!ctx) return;

        const start = ctx.textarea.selectionStart;
        const end = ctx.textarea.selectionEnd;
        const selected = ctx.textarea.value.substring(start, end);

        if (!selected) {
            insertAtCursor(ctx.textarea,
                `\n<${type}>\n  <li>مورد اول</li>\n  <li>مورد دوم</li>\n</${type}>\n`
            );
            return;
        }

        const items = selected.split('\n').filter(l => l.trim()).map(l => `  <li>${l.trim()}</li>`).join('\n');
        wrapSelection(ctx.textarea, `<${type}>\n${items}\n</${type}>`, '');
    };

    window.tbLink = function (btn) {
        const ctx = getEditorContext(btn);
        if (!ctx) return;

        const url = prompt('آدرس لینک:', 'https://');
        if (!url) return;

        const start = ctx.textarea.selectionStart;
        const end = ctx.textarea.selectionEnd;
        const selected = ctx.textarea.value.substring(start, end) || 'کلیک کنید';

        insertAtCursor(ctx.textarea, `<a href="${url}" target="_blank" rel="noopener">${selected}</a>`);
    };

    window.tbImageUrl = function (btn) {
        const ctx = getEditorContext(btn);
        if (!ctx) return;

        const url = prompt('آدرس تصویر:', 'https://');
        if (!url) return;
        const alt = prompt('متن جانشین (alt):', '') || '';

        insertAtCursor(ctx.textarea,
            `\n<img src="${url}" alt="${alt}" style="max-width:100%;height:auto;border-radius:8px;margin:1rem 0;">\n`
        );
    };

    window.tbImageUpload = function (btn) {
        const ctx = getEditorContext(btn);
        if (!ctx) return;
        const input = ctx.editor.querySelector('input[type="file"][accept="image/*"]');
        if (input) input.click();
    };

    window.tbImageUploadHandler = async function (input) {
        const editor = input.closest('.content-editor');
        if (!editor) return;
        const textarea = editor.querySelector('textarea[name="content"]');
        if (!textarea || !input.files[0]) return;

        const form = new FormData();
        form.append('image', input.files[0]);

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content
            || '{{ csrf_token() }}';

        try {
            const res = await fetch('{{ route("admin.posts.upload-content-image") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: form,
            });
            const json = await res.json();
            if (!json.success) throw new Error(json.message || 'Upload failed');

            insertAtCursor(textarea,
                `\n<img src="${json.url}" alt="" style="max-width:100%;height:auto;border-radius:8px;margin:1rem 0;">\n`
            );
        } catch (e) {
            alert('خطا در آپلود تصویر: ' + (e.message || ''));
        } finally {
            input.value = '';
        }
    };

    window.tbVideo = function (btn) {
        const ctx = getEditorContext(btn);
        if (!ctx) return;

        const url = prompt('آدرس ویدئو (YouTube یا آپارات):', '');
        if (!url) return;

        // YouTube
        const ytMatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+)/);
        if (ytMatch) {
            insertAtCursor(ctx.textarea,
                `\n<div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:8px;margin:1rem 0;">`
                + `<iframe src="https://www.youtube.com/embed/${ytMatch[1]}" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" allowfullscreen></iframe>`
                + `</div>\n`
            );
            return;
        }

        // Aparat
        const aparatMatch = url.match(/aparat\.com\/v\/([a-zA-Z0-9]+)/);
        if (aparatMatch) {
            insertAtCursor(ctx.textarea,
                `\n<div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:8px;margin:1rem 0;">`
                + `<iframe src="https://www.aparat.com/video/video/embed/videohash/${aparatMatch[1]}/vt/frame" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" allowfullscreen></iframe>`
                + `</div>\n`
            );
            return;
        }

        // Generic
        insertAtCursor(ctx.textarea,
            `\n<iframe src="${url}" style="width:100%;max-width:800px;height:450px;border:0;border-radius:8px;margin:1rem 0;" allowfullscreen></iframe>\n`
        );
    };

    window.tbTable = function (btn) {
        const ctx = getEditorContext(btn);
        if (!ctx) return;

        insertAtCursor(ctx.textarea,
            `\n<table style="width:100%;border-collapse:collapse;margin:1rem 0;">\n`
            + `  <thead>\n    <tr>\n      <th style="border:1px solid #e5e7eb;padding:8px;background:#f9fafb;">عنوان ۱</th>\n      <th style="border:1px solid #e5e7eb;padding:8px;background:#f9fafb;">عنوان ۲</th>\n    </tr>\n  </thead>\n`
            + `  <tbody>\n    <tr>\n      <td style="border:1px solid #e5e7eb;padding:8px;">مقدار ۱</td>\n      <td style="border:1px solid #e5e7eb;padding:8px;">مقدار ۲</td>\n    </tr>\n  </tbody>\n`
            + `</table>\n`
        );
    };
(function () {
    'use strict';

    /* Accordion: فقط یک کارت باز همزمان */
    window.toggleCard = function (id) {
        const allCards = document.querySelectorAll('.post-card');
        const target   = document.querySelector(`[data-post-id="${id}"]`);
        if (!target) return;

        const isOpen = target.classList.contains('is-open');

        allCards.forEach(card => {
            card.classList.remove('is-open');
            const body = card.querySelector('.post-card-body');
            if (body) body.hidden = true;
            const btn = card.querySelector('.btn-expand');
            if (btn) btn.textContent = 'ویرایش';
        });

        if (!isOpen) {
            target.classList.add('is-open');
            const body = target.querySelector('.post-card-body');
            if (body) body.hidden = false;
            const btn = target.querySelector('.btn-expand');
            if (btn) btn.textContent = 'بستن';
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    window.openNewCard = function () {
        const card = document.getElementById('new-post-card');
        if (!card) return;

        // بستن همه‌ی کارت‌های دیگر
        document.querySelectorAll('.post-card').forEach(c => {
            c.classList.remove('is-open');
            const body = c.querySelector('.post-card-body');
            if (body) body.hidden = true;
        });

        card.classList.remove('hidden');
        const inner = card.querySelector('.post-card');
        if (inner) {
            inner.classList.add('is-open');
            const body = inner.querySelector('.post-card-body');
            if (body) body.hidden = false;
        }

        card.scrollIntoView({ behavior: 'smooth', block: 'start' });

        setTimeout(() => {
            const titleInput = card.querySelector('input[name="title"]');
            if (titleInput) titleInput.focus();
        }, 300);
    };

    window.closeNewCard = function () {
        const card = document.getElementById('new-post-card');
        if (!card) return;

        card.classList.add('hidden');
        const inner = card.querySelector('.post-card');
        if (inner) {
            inner.classList.remove('is-open');
            const body = inner.querySelector('.post-card-body');
            if (body) body.hidden = true;

            const form = inner.querySelector('form');
            if (form) form.reset();

            const preview = inner.querySelector('.thumbnail-preview');
            if (preview) {
                preview.innerHTML = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
            }
        }
    };

    window.previewThumbnail = function (event, previewId) {
        const file = event.target.files[0];
        if (!file) return;
        const container = document.getElementById(previewId);
        if (!container) return;
        container.innerHTML = '';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        container.appendChild(img);
    };

    document.querySelectorAll('.chip input[type="checkbox"]').forEach(input => {
        const update = () => input.closest('.chip')?.classList.toggle('checked', input.checked);
        input.addEventListener('change', update);
        update();
    });

    /* Auto-expand based on URL params */
    document.addEventListener('DOMContentLoaded', () => {
        const params   = new URLSearchParams(window.location.search);
        const newFlag  = params.get('new');
        const expandId = params.get('expand');

        if (newFlag === '1') {
            openNewCard();
        } else if (expandId) {
            setTimeout(() => toggleCard(expandId), 150);
        }

        if (newFlag || expandId) {
            const url = new URL(window.location);
            url.searchParams.delete('new');
            url.searchParams.delete('expand');
            window.history.replaceState({}, '', url);
        }
    });
})();
</script>

@endsection
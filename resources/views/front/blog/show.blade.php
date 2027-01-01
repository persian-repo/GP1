@extends('layouts.front')

@section('title', $post->title . ' | مجله ' . config('app.name'))

@section('content')

@php
    $thumbnail = null;
    if (!empty($post->thumbnail)) {
        $thumbnail = asset('storage/posts/' . $post->thumbnail);
    } elseif ($post->relationLoaded('images') && $post->images->isNotEmpty()) {
        $img = $post->images->firstWhere('image') ?? $post->images->first();
        if ($img && !empty($img->image)) {
            $thumbnail = asset('storage/posts/' . $img->image);
        }
    }

    $categoryName = $post->categories->first()?->name ?? null;
    $publishDate  = $post->published_at ?? $post->created_at;
    $views        = (int) ($post->views_count ?? 0);

    // زمان مطالعه — تخمینی
    $cleanContent = strip_tags($post->content ?? '');
    $wordCount    = count(preg_split('/\s+/u', trim($cleanContent)));
    $readingTime  = max(1, (int) ceil($wordCount / 200));

    $shareUrl   = url()->current();
    $shareTitle = $post->title;

    // مرتبط: پشتیبانی از هر دو نام متغیر
    $relatedList = $related ?? $relatedPosts ?? collect();
@endphp

<style>
    .post-view { max-width: 820px; margin: 0 auto; padding: 1.75rem 0 1rem; }

    /* ─── Breadcrumb ─── */
    .breadcrumbs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.82rem;
        color: var(--muted);
        margin-bottom: 1.5rem;
        overflow-x: auto;
    }
    .breadcrumbs a { color: var(--muted); white-space: nowrap; }
    .breadcrumbs a:hover { color: var(--accent); text-decoration: none; }
    .breadcrumbs .sep { color: #d4d4d0; }
    .breadcrumbs .current {
        color: var(--ink);
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 260px;
    }

    /* ─── تصویر شاخص ─── */
    .post-hero {
        border-radius: var(--radius-lg);
        overflow: hidden;
        margin-bottom: 1.75rem;
        background: var(--paper);
        aspect-ratio: 16 / 9;
    }
    .post-hero img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
    }

    /* ─── هدر مقاله ─── */
    .post-header { margin-bottom: 1.75rem; }
    .post-title {
        font-size: 1.6rem;
        color: var(--ink);
        font-weight: 700;
        line-height: 1.55;
        margin: 0 0 0.9rem;
    }
    @media (max-width: 640px) {
        .post-title { font-size: 1.25rem; }
    }

    .post-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.85rem 1.15rem;
        font-size: 0.82rem;
        color: var(--muted);
        align-items: center;
        padding-bottom: 1.15rem;
        border-bottom: 1px solid var(--divider);
    }
    .post-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .post-meta-item .icon {
        color: var(--accent);
        font-size: 0.95rem;
        line-height: 1;
    }

    /* ─── محتوای مقاله ─── */
    .post-content-wrap {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.75rem 1.5rem;
        margin-bottom: 2rem;
    }
    @media (max-width: 640px) {
        .post-content-wrap { padding: 1.25rem 1rem; }
    }

    .post-content {
        font-size: 0.95rem;
        line-height: 2.05;
        color: #3a3a3a;
        word-wrap: break-word;
    }
    .post-content p { margin: 0 0 1.15rem; }
    .post-content p:last-child { margin-bottom: 0; }

    .post-content h1,
    .post-content h2,
    .post-content h3,
    .post-content h4 {
        color: var(--ink);
        font-weight: 700;
        line-height: 1.55;
        margin: 2rem 0 0.85rem;
        padding-right: 0.9rem;
        position: relative;
    }
    .post-content h1 { font-size: 1.4rem; }
    .post-content h2 { font-size: 1.22rem; }
    .post-content h3 { font-size: 1.08rem; }
    .post-content h4 { font-size: 0.98rem; }

    .post-content h1::before,
    .post-content h2::before,
    .post-content h3::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.4em;
        bottom: 0.4em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }

    .post-content ul,
    .post-content ol {
        margin: 0.5rem 0 1.2rem;
        padding-right: 1.5rem;
    }
    .post-content li { margin-bottom: 0.5rem; line-height: 1.9; }
    .post-content li::marker { color: var(--accent); }

    .post-content img {
        max-width: 100%;
        height: auto;
        border-radius: var(--radius);
        margin: 1.5rem auto;
        display: block;
    }

    .post-content a {
        color: var(--accent);
        text-decoration: none;
        border-bottom: 1px solid rgba(15, 118, 110, 0.35);
        transition: border-color 0.15s;
    }
    .post-content a:hover {
        color: var(--accent-dark);
        border-bottom-color: var(--accent-dark);
    }

    .post-content blockquote {
        border-right: 3px solid var(--accent);
        background: var(--paper);
        padding: 0.85rem 1.15rem;
        margin: 1.35rem 0;
        border-radius: 4px;
        color: #3f3f3f;
        font-style: normal;
    }
    .post-content blockquote p:last-child { margin-bottom: 0; }

    .post-content code {
        background: var(--paper);
        padding: 0.12rem 0.4rem;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
        font-size: 0.86em;
        direction: ltr;
        display: inline-block;
        color: var(--accent-dark);
    }
    .post-content pre {
        background: #f5f3ef;
        padding: 1rem 1.15rem;
        border-radius: var(--radius);
        overflow-x: auto;
        margin: 1.35rem 0;
        direction: ltr;
        text-align: left;
        border: 1px solid var(--divider);
    }
    .post-content pre code {
        background: none;
        padding: 0;
        color: var(--ink);
        font-size: 0.86em;
    }

    .post-content hr {
        border: 0;
        border-top: 1px solid var(--divider);
        margin: 2rem 0;
    }

    .post-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.35rem 0;
        font-size: 0.88rem;
    }
    .post-content th,
    .post-content td {
        border: 1px solid var(--divider);
        padding: 0.55rem 0.85rem;
        text-align: right;
    }
    .post-content th {
        background: var(--paper);
        font-weight: 700;
        color: var(--ink);
    }

    .post-content iframe {
        max-width: 100%;
        border-radius: var(--radius);
        margin: 1.35rem 0;
        display: block;
    }

    /* ─── برچسب‌ها ─── */
    .post-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }
    .post-tag {
        display: inline-block;
        padding: 0.32rem 0.85rem;
        background: var(--paper);
        color: var(--muted);
        border-radius: 999px;
        font-size: 0.78rem;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
    }
    .post-tag:hover {
        background: var(--accent-light);
        color: var(--accent-dark);
        text-decoration: none;
    }

    /* ─── اشتراک‌گذاری ─── */
    .share-bar {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 1.15rem 1.25rem;
        background: var(--surface);
        border-radius: var(--radius-lg);
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }
    .share-bar .share-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--ink);
        margin-left: 0.25rem;
    }
    .share-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.5rem 1rem;
        border-radius: var(--radius);
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
        border: 0;
        cursor: pointer;
        font-family: inherit;
    }
    .share-btn-whatsapp { background: #e7f9ef; color: #15803d; }
    .share-btn-whatsapp:hover { background: #d1f0dd; color: #166534; text-decoration: none; }
    .share-btn-telegram { background: #e3f0fc; color: #0c4a6e; }
    .share-btn-telegram:hover { background: #cfe3f8; color: #075985; text-decoration: none; }
    .share-btn-copy { background: var(--paper); color: var(--muted); }
    .share-btn-copy:hover { background: #ececea; color: var(--ink); }
    .share-btn-copy.copied { background: var(--accent-light); color: var(--accent-dark); }

    /* ─── بخش‌های مرتبط ─── */
    .related-section {
        margin-bottom: 2.5rem;
    }
    .related-title {
        font-size: 1.15rem;
        color: var(--ink);
        margin: 0 0 1.15rem;
        padding-right: 0.9rem;
        position: relative;
        font-weight: 700;
    }
    .related-title::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.35em;
        bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1rem;
    }
    @media (max-width: 640px) {
        .products-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
    }

    .related-posts {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1rem;
    }
    @media (max-width: 640px) {
        .related-posts { grid-template-columns: 1fr; }
    }

    .related-card {
        background: var(--surface);
        border-radius: var(--radius);
        overflow: hidden;
        color: inherit;
        display: flex;
        flex-direction: column;
        transition: background 0.15s;
    }
    .related-card:hover { background: #fefdfb; text-decoration: none; }
    .related-card:hover .related-card-title { color: var(--accent); }

    .related-card-media {
        aspect-ratio: 16 / 10;
        background: var(--paper);
        overflow: hidden;
    }
    .related-card-media img {
        width: 100%; height: 100%; object-fit: cover; display: block;
    }
    .related-card-media.no-image {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c7c7c2;
        font-size: 0.75rem;
    }

    .related-card-body { padding: 0.85rem 1rem 1rem; }
    .related-card-title {
        font-size: 0.9rem;
        color: var(--ink);
        font-weight: 700;
        margin: 0 0 0.4rem;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.15s;
    }
    .related-card-date {
        font-size: 0.72rem;
        color: var(--muted);
        font-variant-numeric: tabular-nums;
    }

    /* ─── دکمه بازگشت ─── */
    .back-to-blog {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.7rem 1.35rem;
        background: var(--paper);
        color: var(--ink);
        border-radius: var(--radius);
        font-size: 0.86rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.15s;
        margin-top: 0.5rem;
    }
    .back-to-blog:hover {
        background: var(--accent-light);
        color: var(--accent-dark);
        text-decoration: none;
    }

    /* ─── Reading Progress ─── */
    .reading-progress {
        position: fixed;
        top: 0;
        right: 0;
        height: 3px;
        width: 0;
        background: var(--accent);
        z-index: 100;
        transition: width 0.1s linear;
        pointer-events: none;
    }
</style>

<div class="reading-progress" id="reading-progress"></div>

<div class="post-view">

    {{-- ─── Breadcrumb ─── --}}
    <nav class="breadcrumbs">
        <a href="{{ url('/') }}">خانه</a>
        <span class="sep">/</span>
        <a href="{{ route('blog.index') }}">مجله</a>
        <span class="sep">/</span>
        <span class="current">{{ $post->title }}</span>
    </nav>

    {{-- ─── تصویر شاخص ─── --}}
    @if($thumbnail)
        <div class="post-hero">
            <img src="{{ $thumbnail }}" alt="{{ $post->title }}" loading="eager">
        </div>
    @endif

    {{-- ─── هدر ─── --}}
    <header class="post-header">
        <h1 class="post-title">{{ $post->title }}</h1>

        <div class="post-meta">
            @if($post->author)
                <span class="post-meta-item">
                    <span class="icon">✎</span>
                    {{ $post->author->name }}
                </span>
            @endif

            <span class="post-meta-item">
                <span class="icon">📅</span>
                {{ $publishDate?->format('Y/m/d') ?? '—' }}
            </span>

            @if($categoryName)
                <span class="post-meta-item">
                    <span class="icon">◈</span>
                    {{ $categoryName }}
                </span>
            @endif

            @if($views > 0)
                <span class="post-meta-item">
                    <span class="icon">👁</span>
                    {{ number_format($views) }} بازدید
                </span>
            @endif

            <span class="post-meta-item">
                <span class="icon">⏱</span>
                {{ $readingTime }} دقیقه مطالعه
            </span>
        </div>
    </header>

    {{-- ─── محتوا ─── --}}
    <article class="post-content-wrap">
        @if(!empty($post->content))
            <div class="post-content">
                {!! $post->content !!}
            </div>
        @else
            <p style="color: var(--muted); text-align: center; padding: 2rem 0;">
                محتوای این مقاله هنوز تکمیل نشده است.
            </p>
        @endif
    </article>

    {{-- ─── برچسب‌ها ─── --}}
    @if($post->tags->isNotEmpty())
        <div class="post-tags">
            @foreach($post->tags as $tag)
                <span class="post-tag">#{{ $tag->name }}</span>
            @endforeach
        </div>
    @endif

    {{-- ─── اشتراک‌گذاری ─── --}}
    <div class="share-bar">
        <span class="share-label">اشتراک‌گذاری:</span>

        <a href="https://wa.me/?text={{ urlencode($shareTitle . ' - ' . $shareUrl) }}"
           target="_blank" rel="noopener"
           class="share-btn share-btn-whatsapp">
            واتساپ
        </a>

        <a href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}"
           target="_blank" rel="noopener"
           class="share-btn share-btn-telegram">
            تلگرام
        </a>

        <button type="button"
                class="share-btn share-btn-copy"
                id="copy-link-btn"
                data-url="{{ $shareUrl }}">
            کپی لینک
        </button>
    </div>

    {{-- ─── محصولات مرتبط ─── --}}
    @if($post->relationLoaded('products') && $post->products->isNotEmpty())
        <section class="related-section">
            <h2 class="related-title">محصولات مرتبط</h2>
            <div class="products-grid">
                @foreach($post->products as $product)
                    <x-front.product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ─── مقالات مرتبط ─── --}}
    @if($relatedList->isNotEmpty())
        <section class="related-section">
            <h2 class="related-title">مقالات مرتبط</h2>
            <div class="related-posts">
                @foreach($relatedList as $relatedPost)
                    @php
                        $relatedThumb = null;
                        if (!empty($relatedPost->thumbnail)) {
                            $relatedThumb = asset('storage/posts/' . $relatedPost->thumbnail);
                        } elseif ($relatedPost->relationLoaded('images') && $relatedPost->images->isNotEmpty()) {
                            $rImg = $relatedPost->images->firstWhere('image') ?? $relatedPost->images->first();
                            if ($rImg && !empty($rImg->image)) {
                                $relatedThumb = asset('storage/posts/' . $rImg->image);
                            }
                        }
                    @endphp

                    <a href="{{ route('blog.show', $relatedPost->slug) }}" class="related-card">
                        <div class="related-card-media {{ $relatedThumb ? '' : 'no-image' }}">
                            @if($relatedThumb)
                                <img src="{{ $relatedThumb }}" alt="{{ $relatedPost->title }}" loading="lazy">
                            @else
                                بدون تصویر
                            @endif
                        </div>
                        <div class="related-card-body">
                            <h3 class="related-card-title">{{ $relatedPost->title }}</h3>
                            <div class="related-card-date">
                                {{ ($relatedPost->published_at ?? $relatedPost->created_at)?->format('Y/m/d') }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ─── دکمه بازگشت ─── --}}
    <a href="{{ route('blog.index') }}" class="back-to-blog">← بازگشت به مجله</a>

</div>

<script>
(function () {
    'use strict';

    /* ═══════ Reading Progress ═══════ */
    var progressBar = document.getElementById('reading-progress');
    var article = document.querySelector('.post-content-wrap');

    if (progressBar && article) {
        var updateProgress = function () {
            var rect = article.getBoundingClientRect();
            var winHeight = window.innerHeight;
            var total = article.offsetHeight - winHeight + 200;
            var scrolled = Math.min(Math.max(-rect.top + 100, 0), total);
            var pct = total > 0 ? Math.min(100, (scrolled / total) * 100) : 100;
            progressBar.style.width = pct + '%';
        };

        window.addEventListener('scroll', updateProgress, { passive: true });
        window.addEventListener('resize', updateProgress);
        updateProgress();
    }

    /* ═══════ Copy Link ═══════ */
    var copyBtn = document.getElementById('copy-link-btn');
    if (copyBtn) {
        copyBtn.addEventListener('click', async function () {
            var url = this.dataset.url || window.location.href;

            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(url);
                } else {
                    // fallback برای مرورگرهای قدیمی
                    var tmp = document.createElement('textarea');
                    tmp.value = url;
                    tmp.style.position = 'fixed';
                    tmp.style.opacity = '0';
                    document.body.appendChild(tmp);
                    tmp.select();
                    document.execCommand('copy');
                    document.body.removeChild(tmp);
                }

                this.textContent = '✓ کپی شد';
                this.classList.add('copied');
                setTimeout(() => {
                    this.textContent = 'کپی لینک';
                    this.classList.remove('copied');
                }, 1800);
            } catch (e) {
                alert('کپی لینک ناموفق بود. آدرس را دستی کپی کنید:\n' + url);
            }
        });
    }
})();
</script>

@endsection
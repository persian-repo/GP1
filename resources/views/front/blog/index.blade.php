@extends('layouts.front')

@section('title', 'مجله | ' . config('app.name'))

@section('content')

@php
    // Helper: استخراج تصویر شاخص از thumbnail یا gallery
    $postThumb = function ($post) {
        if (!$post) return null;
        if (!empty($post->thumbnail)) {
            return asset('storage/posts/' . $post->thumbnail);
        }
        if ($post->relationLoaded('images') && $post->images->isNotEmpty()) {
            $img = $post->images->firstWhere('image') ?? $post->images->first();
            if ($img && !empty($img->image)) {
                return asset('storage/posts/' . $img->image);
            }
        }
        return null;
    };
@endphp

<style>
    .blog-wrap { padding-bottom: 1rem; }
    .blog-section { margin-bottom: 2.75rem; }
    @media (max-width: 640px) {
        .blog-section { margin-bottom: 1.75rem; }
    }

    /* ─── هیرو ─── */
    .blog-hero {
        position: relative;
        margin-bottom: 2rem;
        overflow: hidden;
        border-radius: var(--radius-lg);
    }
    .blog-hero-track {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
    }
    .blog-hero-track::-webkit-scrollbar { display: none; }

    .blog-hero-slide {
        flex: 0 0 100%;
        min-width: 100%;
        scroll-snap-align: start;
        position: relative;
        height: 380px;
        display: flex;
        align-items: flex-end;
        background: #1a1a1a;
        overflow: hidden;
    }
    .blog-hero-slide img.hero-bg {
        position: absolute; inset: 0;
        width: 100%; height: 100%; object-fit: cover;
        opacity: 0.65;
    }
    .blog-hero-slide::after {
        content: ""; position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.2) 55%, transparent 100%);
    }
    .blog-hero-content {
        position: relative; z-index: 2;
        max-width: 720px;
        padding: 2rem 1.75rem;
        color: #fff;
    }
    .blog-hero-title {
        font-size: 1.55rem; font-weight: 700;
        margin: 0 0 0.6rem; line-height: 1.55;
        text-shadow: 0 2px 12px rgba(0,0,0,0.5);
    }
    .blog-hero-desc {
        font-size: 0.94rem; opacity: 0.95;
        margin: 0 0 1.15rem; line-height: 1.85;
    }
    .blog-hero-btn {
        display: inline-block;
        padding: 0.65rem 1.65rem;
        background: var(--accent); color: #fff;
        border-radius: var(--radius);
        font-size: 0.88rem; font-weight: 700;
        transition: background 0.15s;
    }
    .blog-hero-btn:hover {
        background: var(--accent-dark); color: #fff; text-decoration: none;
    }

    .blog-hero-dots {
        position: absolute; bottom: 14px; left: 0; right: 0;
        display: flex; justify-content: center; gap: 0.35rem;
        z-index: 3;
    }
    .blog-hero-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        border: 0; padding: 0; cursor: pointer;
        transition: background 0.15s, width 0.2s;
    }
    .blog-hero-dot.is-active {
        background: #fff;
        width: 24px;
        border-radius: 4px;
    }

    @media (max-width: 640px) {
        .blog-hero-slide { height: 280px; }
        .blog-hero-content { padding: 1.25rem 1.15rem; }
        .blog-hero-title { font-size: 1.15rem; }
        .blog-hero-desc { font-size: 0.82rem; }
    }

    /* ─── سرتیتر ─── */
    .sec-head {
        display: flex; align-items: baseline; justify-content: space-between;
        gap: 1rem; margin-bottom: 1.25rem;
    }
    .sec-head h2 {
        font-size: 1.15rem; color: var(--ink);
        margin: 0; padding-right: 0.9rem;
        position: relative; font-weight: 700;
    }
    .sec-head h2::before {
        content: ""; position: absolute;
        right: 0; top: 0.35em; bottom: 0.35em;
        width: 3px; background: var(--accent); border-radius: 2px;
    }
    .sec-head .view-all {
        font-size: 0.82rem; font-weight: 700;
        color: var(--accent); white-space: nowrap;
    }
    .sec-head .view-all:hover { color: var(--accent-dark); text-decoration: none; }

    /* ─── شبکه مقالات ─── */
    .post-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1.15rem;
    }
    .post-grid.featured {
        grid-template-columns: 1.5fr 1fr 1fr;
        grid-auto-rows: 1fr;
    }
    @media (max-width: 900px) {
        .post-grid.featured { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 640px) {
        .post-grid, .post-grid.featured { grid-template-columns: 1fr; }
    }

    /* ─── کارت مقاله ─── */
    .post-card {
        background: var(--surface);
        border-radius: var(--radius);
        overflow: hidden;
        display: flex; flex-direction: column;
        color: inherit;
        transition: background 0.15s;
    }
    .post-card:hover { text-decoration: none; background: #fefdfb; }
    .post-card:hover .post-title { color: var(--accent); }

    .post-card-media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        background: var(--paper);
        overflow: hidden;
    }
    .post-card-media img {
        width: 100%; height: 100%; object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }
    .post-card:hover .post-card-media img { transform: scale(1.03); }
    .post-grid.featured .post-card:first-child .post-card-media {
        aspect-ratio: 16 / 11;
    }
    @media (max-width: 900px) {
        .post-grid.featured .post-card:first-child .post-card-media {
            aspect-ratio: 16 / 10;
        }
    }

    .post-card-media.no-image {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c7c7c2;
        font-size: 0.78rem;
    }

    .post-card-body {
        padding: 0.95rem 1.05rem 1.1rem;
        display: flex; flex-direction: column;
        flex: 1;
    }
    .post-meta {
        font-size: 0.72rem; color: var(--muted);
        margin-bottom: 0.45rem;
        font-variant-numeric: tabular-nums;
        display: flex; align-items: center; gap: 0.5rem;
        flex-wrap: wrap;
    }
    .post-meta .dot { opacity: 0.4; }

    .post-title {
        font-size: 0.92rem; color: var(--ink);
        margin: 0 0 0.5rem; font-weight: 700;
        line-height: 1.6;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
        transition: color 0.15s;
    }
    .post-grid.featured .post-card:first-child .post-title {
        font-size: 1.08rem;
        line-height: 1.55;
    }
    .post-excerpt {
        font-size: 0.82rem; color: var(--muted);
        line-height: 1.8;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
        margin: 0;
    }
    .post-grid.featured .post-card:first-child .post-excerpt {
        -webkit-line-clamp: 3;
    }
    .post-card:hover .post-excerpt { color: #5a5a54; }

    /* ─── خبرنامه ─── */
    .newsletter-box {
        background: var(--accent-light);
        border-radius: var(--radius-lg);
        padding: 2.25rem 1.75rem;
        text-align: center;
    }
    .newsletter-box h3 {
        font-size: 1.15rem; color: var(--accent-dark);
        margin: 0 0 0.55rem; font-weight: 700;
    }
    .newsletter-box p {
        color: var(--accent-dark); opacity: 0.85;
        font-size: 0.9rem; margin: 0 0 1.25rem;
        line-height: 1.85;
    }
    .newsletter-form {
        display: flex; gap: 0.5rem;
        max-width: 440px; margin: 0 auto;
    }
    .newsletter-form input {
        flex: 1;
        padding: 0.7rem 0.95rem;
        background: #fff; border: 0;
        border-radius: var(--radius);
        font-size: 0.88rem; font-family: inherit;
        direction: ltr;
    }
    .newsletter-form input:focus {
        outline: 2px solid var(--accent); outline-offset: 1px;
    }
    .newsletter-form button {
        padding: 0.7rem 1.35rem;
        background: var(--accent); color: #fff;
        border: 0; border-radius: var(--radius);
        font-size: 0.88rem; font-weight: 700;
        cursor: pointer;
        transition: background 0.15s;
    }
    .newsletter-form button:hover { background: var(--accent-dark); }
    @media (max-width: 480px) {
        .newsletter-form { flex-direction: column; }
    }

    /* ─── صفحه‌بندی ─── */
    .pagination-wrap {
        display: flex; justify-content: center;
        margin-top: 2rem; padding-top: 1.5rem;
        border-top: 1px solid var(--divider);
    }
    .pagination {
        display: flex; flex-wrap: wrap;
        gap: 0.4rem; justify-content: center;
    }
    .page-btn {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 36px; height: 36px; padding: 0 0.7rem;
        background: var(--surface); color: var(--ink);
        border-radius: var(--radius);
        font-size: 0.84rem; font-weight: 500;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
    }
    .page-btn:hover {
        background: var(--accent-light); color: var(--accent-dark);
        text-decoration: none;
    }
    .page-btn.current { background: var(--accent); color: #fff; font-weight: 700; }
    .page-btn.disabled { color: var(--muted); opacity: 0.5; pointer-events: none; }

    /* ─── حالت خالی ─── */
    .empty-blog {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 3rem 1.5rem;
        text-align: center;
        color: var(--muted);
        font-size: 0.92rem;
    }
</style>

<div class="blog-wrap">

    @foreach($sections as $section)

        @switch($section->type)

            {{-- ═══ هیرو ═══ --}}
            @case('hero_slider')
                @php $slides = is_array($section->items) ? $section->items : $section->items->toArray(); @endphp
                @if(!empty($slides))
                    <section class="blog-section">
                        <div class="blog-hero">
                            <div class="blog-hero-track" id="blog-hero-track">
                                @foreach($slides as $i => $slide)
                                    <div class="blog-hero-slide">
                                        @if(!empty($slide['bg_image']))
                                            <img class="hero-bg"
                                                 src="{{ asset('storage/' . $slide['bg_image']) }}"
                                                 alt=""
                                                 loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                                                 fetchpriority="{{ $i === 0 ? 'high' : 'auto' }}">
                                        @endif
                                        <div class="blog-hero-content">
                                            @if(!empty($slide['title']))
                                                <h1 class="blog-hero-title">{{ $slide['title'] }}</h1>
                                            @endif
                                            @if(!empty($slide['description']))
                                                <p class="blog-hero-desc">{{ $slide['description'] }}</p>
                                            @endif
                                            @if(!empty($slide['button_text']))
                                                <a href="{{ $slide['button_link'] ?? '#' }}" class="blog-hero-btn">
                                                    {{ $slide['button_text'] }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if(count($slides) > 1)
                                <div class="blog-hero-dots" id="blog-hero-dots">
                                    @foreach($slides as $i => $slide)
                                        <button type="button"
                                                class="blog-hero-dot {{ $i === 0 ? 'is-active' : '' }}"
                                                data-index="{{ $i }}"
                                                aria-label="اسلاید {{ $i + 1 }}"></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>
                @endif
            @break

            {{-- ═══ بنرها ═══ --}}
            @case('banner')
                @php $banners = is_array($section->items) ? $section->items : $section->items->toArray(); @endphp
                @if(!empty($banners))
                    <section class="blog-section">
                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;">
                            @foreach($banners as $banner)
                                @php $b = is_array($banner) ? $banner : (array) $banner; @endphp
                                <a href="{{ $b['link'] ?? '#' }}"
                                   style="display:block;background:var(--surface);border-radius:var(--radius);overflow:hidden;color:inherit;transition:background 0.15s;">
                                    @if(!empty($b['image']))
                                        <div style="height:160px;overflow:hidden;background:var(--paper);">
                                            <img src="{{ asset('storage/' . $b['image']) }}"
                                                 alt="{{ $b['title'] ?? '' }}"
                                                 style="width:100%;height:100%;object-fit:cover;display:block;"
                                                 loading="lazy">
                                        </div>
                                    @endif
                                    @if(!empty($b['title']) || !empty($b['subtitle']))
                                        <div style="padding:0.85rem 1rem;">
                                            @if(!empty($b['title']))
                                                <h3 style="font-size:0.95rem;margin:0 0 0.25rem;color:var(--ink);font-weight:700;">{{ $b['title'] }}</h3>
                                            @endif
                                            @if(!empty($b['subtitle']))
                                                <p style="font-size:0.8rem;color:var(--muted);margin:0;">{{ $b['subtitle'] }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @break

            {{-- ═══ مقالات ویژه ═══ --}}
            @case('featured_posts')
                @if($section->items->isNotEmpty())
                    <section class="blog-section">
                        <div class="sec-head">
                            <h2>{{ $section->title }}</h2>
                        </div>

                        <div class="post-grid featured">
                            @foreach($section->items as $post)
                                @php $img = $postThumb($post); @endphp
                                <a href="{{ route('blog.show', $post->slug) }}" class="post-card">
                                    <div class="post-card-media {{ $img ? '' : 'no-image' }}">
                                        @if($img)
                                            <img src="{{ $img }}" alt="{{ $post->title }}" loading="lazy">
                                        @else
                                            بدون تصویر
                                        @endif
                                    </div>
                                    <div class="post-card-body">
                                        <div class="post-meta">
                                            <span>{{ $post->published_at?->format('Y/m/d') ?? $post->created_at?->format('Y/m/d') }}</span>
                                            @if($post->views_count)
                                                <span class="dot">·</span>
                                                <span>{{ number_format($post->views_count) }} بازدید</span>
                                            @endif
                                        </div>
                                        <h3 class="post-title">{{ $post->title }}</h3>
                                        @if(!empty($post->excerpt))
                                            <p class="post-excerpt">{{ $post->excerpt }}</p>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @break

            {{-- ═══ لیست مقالات (paginated) ═══ --}}
            @case('posts_list')
                @if($section->items instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <section class="blog-section">
                        <div class="sec-head">
                            <h2>{{ $section->title }}</h2>
                        </div>

                        @if($section->items->count())
                            <div class="post-grid">
                                @foreach($section->items as $post)
                                    @php $img = $postThumb($post); @endphp
                                    <a href="{{ route('blog.show', $post->slug) }}" class="post-card">
                                        <div class="post-card-media {{ $img ? '' : 'no-image' }}">
                                            @if($img)
                                                <img src="{{ $img }}" alt="{{ $post->title }}" loading="lazy">
                                            @else
                                                بدون تصویر
                                            @endif
                                        </div>
                                        <div class="post-card-body">
                                            <div class="post-meta">
                                                <span>{{ $post->published_at?->format('Y/m/d') ?? $post->created_at?->format('Y/m/d') }}</span>
                                                @if($post->views_count)
                                                    <span class="dot">·</span>
                                                    <span>{{ number_format($post->views_count) }} بازدید</span>
                                                @endif
                                            </div>
                                            <h3 class="post-title">{{ $post->title }}</h3>
                                            @if(!empty($post->excerpt))
                                                <p class="post-excerpt">{{ $post->excerpt }}</p>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            </div>

                            @if($section->items->hasPages())
                                <div class="pagination-wrap">
                                    <nav class="pagination" aria-label="صفحه‌بندی">
                                        @if($section->items->onFirstPage())
                                            <span class="page-btn disabled">قبلی</span>
                                        @else
                                            <a href="{{ $section->items->previousPageUrl() }}" class="page-btn">قبلی</a>
                                        @endif

                                        @foreach($section->items->getUrlRange(max(1, $section->items->currentPage() - 2), min($section->items->lastPage(), $section->items->currentPage() + 2)) as $page => $url)
                                            @if($page == $section->items->currentPage())
                                                <span class="page-btn current">{{ $page }}</span>
                                            @else
                                                <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                            @endif
                                        @endforeach

                                        @if($section->items->hasMorePages())
                                            <a href="{{ $section->items->nextPageUrl() }}" class="page-btn">بعدی</a>
                                        @else
                                            <span class="page-btn disabled">بعدی</span>
                                        @endif
                                    </nav>
                                </div>
                            @endif
                        @else
                            <div class="empty-blog">هنوز مقاله‌ای منتشر نشده است.</div>
                        @endif
                    </section>
                @endif
            @break

            {{-- ═══ پربازدیدترین‌ها ═══ --}}
            @case('popular_posts')
                @if($section->items->isNotEmpty())
                    <section class="blog-section">
                        <div class="sec-head">
                            <h2>{{ $section->title }}</h2>
                        </div>

                        <div class="post-grid">
                            @foreach($section->items as $post)
                                @php $img = $postThumb($post); @endphp
                                <a href="{{ route('blog.show', $post->slug) }}" class="post-card">
                                    <div class="post-card-media {{ $img ? '' : 'no-image' }}">
                                        @if($img)
                                            <img src="{{ $img }}" alt="{{ $post->title }}" loading="lazy">
                                        @else
                                            بدون تصویر
                                        @endif
                                    </div>
                                    <div class="post-card-body">
                                        <div class="post-meta">
                                            <span>{{ number_format($post->views_count ?? 0) }} بازدید</span>
                                        </div>
                                        <h3 class="post-title">{{ $post->title }}</h3>
                                        @if(!empty($post->excerpt))
                                            <p class="post-excerpt">{{ $post->excerpt }}</p>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @break

            {{-- ═══ خبرنامه ═══ --}}
            @case('newsletter')
                @php $n = is_array($section->items) ? $section->items : []; @endphp
                <section class="blog-section">
                    <div class="newsletter-box">
                        <h3>{{ $n['heading'] ?? 'عضویت در خبرنامه' }}</h3>
                        @if(!empty($n['description']))
                            <p>{{ $n['description'] }}</p>
                        @endif
                        <form method="POST" action="#" class="newsletter-form"
                              onsubmit="event.preventDefault();alert('به‌زودی فعال می‌شود');">
                            @csrf
                            <input type="email" placeholder="ایمیل خود را وارد کنید" required dir="ltr">
                            <button type="submit">{{ $n['button_text'] ?? 'عضویت' }}</button>
                        </form>
                    </div>
                </section>
            @break

            {{-- ═══ HTML سفارشی ═══ --}}
            @case('custom_html')
                @if(!empty($section->items))
                    <section class="blog-section">
                        {!! $section->items !!}
                    </section>
                @endif
            @break

        @endswitch

    @endforeach

</div>

<script>
(function () {
    'use strict';

    var track = document.getElementById('blog-hero-track');
    if (!track) return;
    var slides = track.querySelectorAll('.blog-hero-slide');
    if (slides.length < 2) return;

    var dots = document.querySelectorAll('#blog-hero-dots .blog-hero-dot');
    var current = 0;
    var autoplayTimer;

    function goTo(index) {
        current = (index + slides.length) % slides.length;
        track.scrollTo({ left: slides[current].offsetLeft, behavior: 'smooth' });
        dots.forEach(function (d, i) {
            d.classList.toggle('is-active', i === current);
        });
    }

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(this.dataset.index, 10));
            restartAutoplay();
        });
    });

    /* همگام با swipe */
    var scrollTimer;
    track.addEventListener('scroll', function () {
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(function () {
            var index = Math.round(track.scrollLeft / track.clientWidth);
            if (index !== current) {
                current = index;
                dots.forEach(function (d, i) {
                    d.classList.toggle('is-active', i === current);
                });
            }
        }, 80);
    }, { passive: true });

    function startAutoplay() {
        autoplayTimer = setInterval(function () { goTo(current + 1); }, 7000);
    }
    function stopAutoplay() { clearInterval(autoplayTimer); }
    function restartAutoplay() { stopAutoplay(); startAutoplay(); }

    track.addEventListener('mouseenter', stopAutoplay);
    track.addEventListener('touchstart', stopAutoplay, { passive: true });
    track.addEventListener('mouseleave', startAutoplay);

    startAutoplay();
})();
</script>

@endsection
@extends('layouts.front')

@section('title', config('app.name', 'GP Store') . ' | فروشگاه')

@section('content')

<style>
    .home-wrap { padding-bottom: 1rem; }
    .home-section { margin-bottom: 2.5rem; }
    @media (max-width: 640px) {
        .home-section { margin-bottom: 1.75rem; }
    }

    /* ═══════════════════════════════════════════
       هیرو
       ═══════════════════════════════════════════ */
    .hero {
        position: relative;
        margin-bottom: 2rem;
        overflow: hidden;
    }
    .hero-track {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        scrollbar-width: none;
    }
    .hero-track::-webkit-scrollbar { display: none; }

    .hero-slide {
        flex: 0 0 100%;
        min-width: 100%;
        scroll-snap-align: start;
        position: relative;
        height: 420px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        background: #1a1a1a;
        overflow: hidden;
    }
    .hero-slide img.hero-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.7;
    }
    .hero-slide::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.15) 60%, transparent 100%);
        pointer-events: none;
    }
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 720px;
        text-align: center;
        padding: 2rem 1.5rem 3rem;
        color: #fff;
    }
    .hero-title {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0 0 0.65rem;
        line-height: 1.5;
        text-shadow: 0 2px 8px rgba(0,0,0,0.4);
    }
    .hero-desc {
        font-size: 0.92rem;
        margin: 0 0 1.25rem;
        opacity: 0.95;
        line-height: 1.8;
    }
    .hero-btn {
        display: inline-block;
        padding: 0.7rem 1.75rem;
        background: var(--accent);
        color: #fff;
        border-radius: var(--radius);
        font-size: 0.9rem;
        font-weight: 700;
        transition: background 0.15s;
    }
    .hero-btn:hover { background: var(--accent-dark); color: #fff; text-decoration: none; }

    .hero-dots {
        position: absolute;
        bottom: 16px;
        left: 0; right: 0;
        display: flex;
        justify-content: center;
        gap: 0.4rem;
        z-index: 3;
    }
    .hero-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        border: 0; padding: 0;
        cursor: pointer;
        transition: background 0.15s, width 0.2s;
    }
    .hero-dot.is-active {
        background: #fff;
        width: 24px;
        border-radius: 4px;
    }

    @media (max-width: 640px) {
        .hero-slide { height: 300px; }
        .hero-content { padding: 1.25rem 1rem 2.5rem; }
        .hero-title { font-size: 1.2rem; }
        .hero-desc { font-size: 0.82rem; }
        .hero-btn { padding: 0.6rem 1.35rem; font-size: 0.84rem; }
    }

    /* ═══════════════════════════════════════════
       سرتیتر بخش
       ═══════════════════════════════════════════ */
    .sec-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.1rem;
    }
    .sec-head h2 {
        font-size: 1.1rem;
        color: var(--ink);
        margin: 0;
        padding-right: 0.85rem;
        position: relative;
        font-weight: 700;
    }
    .sec-head h2::before {
        content: "";
        position: absolute;
        right: 0; top: 0.35em; bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }
    .sec-head .view-all {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--accent);
        white-space: nowrap;
    }
    .sec-head .view-all:hover { color: var(--accent-dark); text-decoration: none; }

    @media (max-width: 640px) {
        .sec-head h2 { font-size: 1rem; }
    }

    /* ═══════════════════════════════════════════
       بنرها
       ═══════════════════════════════════════════ */
    .banner-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1rem;
    }
    .banner-item {
        display: block;
        background: var(--surface);
        border-radius: var(--radius);
        overflow: hidden;
        color: inherit;
        transition: background 0.15s;
    }
    .banner-item:hover { text-decoration: none; }
    .banner-item:hover h3 { color: var(--accent); }
    .banner-media {
        width: 100%;
        height: 160px;
        overflow: hidden;
        background: var(--paper);
    }
    .banner-media img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
    }
    .banner-caption { padding: 0.85rem 1rem; }
    .banner-caption h3 {
        font-size: 0.95rem;
        color: var(--ink);
        margin: 0 0 0.25rem;
        transition: color 0.15s;
    }
    .banner-caption p {
        font-size: 0.8rem;
        color: var(--muted);
        margin: 0;
    }
    @media (max-width: 640px) {
        .banner-media { height: 130px; }
    }

    /* ═══════════════════════════════════════════
       دسته‌بندی‌ها — اسکرول افقی
       ═══════════════════════════════════════════ */
    .cat-scroll {
        display: flex;
        gap: 0.7rem;
        overflow-x: auto;
        padding: 0.2rem 0 0.5rem;
        scroll-snap-type: x proximity;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }
    .cat-scroll::-webkit-scrollbar { display: none; }

    .cat-pill {
        flex: 0 0 auto;
        width: 88px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 0.4rem;
        background: var(--surface);
        border-radius: var(--radius);
        color: var(--ink);
        text-decoration: none;
        scroll-snap-align: start;
        transition: background 0.15s;
        text-align: center;
    }
    .cat-pill:hover {
        background: var(--accent-light);
        color: var(--accent-dark);
        text-decoration: none;
    }
    .cat-pill img,
    .cat-pill .cat-placeholder {
        width: 44px; height: 44px;
        object-fit: contain;
        border-radius: 50%;
        background: var(--paper);
        display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem; color: #c7c7c2;
    }
    .cat-pill span {
        font-size: 0.76rem;
        font-weight: 500;
        line-height: 1.4;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    @media (min-width: 900px) {
        .cat-scroll {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            overflow: visible;
        }
        .cat-pill { width: auto; }
    }

    /* ═══════════════════════════════════════════
       محصولات — اسکرول افقی در موبایل
       ═══════════════════════════════════════════ */
    .h-scroll {
        display: flex;
        gap: 0.75rem;
        overflow-x: auto;
        padding: 0.25rem 0 0.5rem;
        scroll-snap-type: x proximity;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }
    .h-scroll::-webkit-scrollbar { display: none; }
    .h-scroll > * {
        flex: 0 0 auto;
        width: 168px;
        scroll-snap-align: start;
    }
    @media (min-width: 768px) {
        .h-scroll {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            overflow: visible;
        }
        .h-scroll > * { width: auto; }
    }
    @media (min-width: 1200px) {
        .h-scroll { grid-template-columns: repeat(5, 1fr); }
    }

    /* ═══════════════════════════════════════════
       مقالات — اسکرول افقی در موبایل
       ═══════════════════════════════════════════ */
    .post-card {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 0.7rem;
        display: flex;
        flex-direction: column;
        color: inherit;
    }
    .post-card:hover { text-decoration: none; }
    .post-card:hover h3 { color: var(--accent); }
    .post-card img {
        width: 100%; height: 130px;
        object-fit: cover;
        border-radius: 4px;
        margin-bottom: 0.55rem;
        display: block;
    }
    .post-card .meta {
        font-size: 0.7rem;
        color: var(--muted);
        margin-bottom: 0.3rem;
        font-variant-numeric: tabular-nums;
    }
    .post-card h3 {
        font-size: 0.85rem;
        color: var(--ink);
        margin: 0 0 0.4rem;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.15s;
    }
    .post-card p {
        font-size: 0.75rem;
        color: var(--muted);
        margin: 0;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* ═══════════════════════════════════════════
       اسکرول افقی برای موبایل — ارتفاع پست
       ═══════════════════════════════════════════ */
    .h-scroll.posts-scroll > * { width: 240px; }
    @media (min-width: 768px) {
        .h-scroll.posts-scroll { grid-template-columns: repeat(3, 1fr); }
        .h-scroll.posts-scroll > * { width: auto; }
    }
    @media (min-width: 1100px) {
        .h-scroll.posts-scroll { grid-template-columns: repeat(4, 1fr); }
    }
</style>

<div class="home-wrap">

    @foreach($sections as $section)

        @switch($section->type)

            {{-- ═══════ هیرو ═══════ --}}
            @case('hero_slider')
                @php $slides = is_array($section->items) ? $section->items : $section->items->toArray(); @endphp
                @if(!empty($slides))
                    <section class="hero">
                        <div class="hero-track" id="hero-track">
                            @foreach($slides as $i => $slide)
                                <div class="hero-slide" data-index="{{ $i }}">
                                    @if(!empty($slide['bg_image']))
                                        <img class="hero-bg"
                                             src="{{ asset('storage/' . $slide['bg_image']) }}"
                                             alt=""
                                             loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                                             fetchpriority="{{ $i === 0 ? 'high' : 'auto' }}">
                                    @endif
                                    <div class="hero-content">
                                        @if(!empty($slide['title']))
                                            <h1 class="hero-title">{{ $slide['title'] }}</h1>
                                        @endif
                                        @if(!empty($slide['description']))
                                            <p class="hero-desc">{{ $slide['description'] }}</p>
                                        @endif
                                        @if(!empty($slide['button_text']))
                                            <a href="{{ $slide['button_link'] ?? route('products.index') }}" class="hero-btn">
                                                {{ $slide['button_text'] }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if(count($slides) > 1)
                            <div class="hero-dots" id="hero-dots">
                                @foreach($slides as $i => $slide)
                                    <button type="button"
                                            class="hero-dot {{ $i === 0 ? 'is-active' : '' }}"
                                            data-index="{{ $i }}"
                                            aria-label="اسلاید {{ $i + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif
            @break

            {{-- ═══════ بنرها ═══════ --}}
            @case('banner')
                @php $banners = is_array($section->items) ? $section->items : $section->items->toArray(); @endphp
                @if(!empty($banners))
                    <section class="home-section">
                        <div class="banner-grid">
                            @foreach($banners as $banner)
                                @php
                                    $b = is_array($banner) ? $banner : (array) $banner;
                                @endphp
                                <a href="{{ $b['link'] ?? '#' }}" class="banner-item">
                                    @if(!empty($b['image']))
                                        <div class="banner-media">
                                            <img src="{{ asset('storage/' . $b['image']) }}"
                                                 alt="{{ $b['title'] ?? 'بنر' }}"
                                                 loading="lazy">
                                        </div>
                                    @endif
                                    @if(!empty($b['title']) || !empty($b['subtitle']))
                                        <div class="banner-caption">
                                            @if(!empty($b['title']))
                                                <h3>{{ $b['title'] }}</h3>
                                            @endif
                                            @if(!empty($b['subtitle']))
                                                <p>{{ $b['subtitle'] }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @break

            {{-- ═══════ دسته‌بندی‌ها ═══════ --}}
            @case('category_grid')
                @if($section->items->isNotEmpty())
                    <section class="home-section">
                        <div class="sec-head">
                            <h2>{{ $section->title ?? 'دسته‌بندی‌ها' }}</h2>
                            <a href="{{ route('categories.index') }}" class="view-all">همه دسته‌ها ←</a>
                        </div>

                        <div class="cat-scroll">
                            @foreach($section->items as $cat)
                                <a href="{{ route('categories.show', $cat->slug) }}" class="cat-pill">
                                    @if(!empty($cat->icon))
                                        <img src="{{ asset('storage/categories/' . $cat->icon) }}"
                                             alt="{{ $cat->title }}"
                                             loading="lazy">
                                    @else
                                        <div class="cat-placeholder">▪</div>
                                    @endif
                                    <span>{{ $cat->title }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @break

            {{-- ═══════ محصولات ═══════ --}}
            @case('product_slider')
                @if($section->items->isNotEmpty())
                    <section class="home-section">
                        <div class="sec-head">
                            <h2>{{ $section->title ?? 'محصولات ویژه' }}</h2>
                            <a href="{{ route('products.index') }}" class="view-all">مشاهده همه ←</a>
                        </div>

                        <div class="h-scroll">
                            @foreach($section->items as $product)
                                <x-front.product-card :product="$product" :showActions="false" />
                            @endforeach
                        </div>
                    </section>
                @endif
            @break

            {{-- ═══════ مقالات ═══════ --}}
            @case('post_slider')
                @if($section->items->isNotEmpty())
                    <section class="home-section">
                        <div class="sec-head">
                            <h2>{{ $section->title ?? 'آخرین مقالات' }}</h2>
                            <a href="{{ route('blog.index') }}" class="view-all">مجله ←</a>
                        </div>

                        <div class="h-scroll posts-scroll">
                            @foreach($section->items as $post)
                                @php
                                    $postImage = null;
                                    if (!empty($post->thumbnail)) {
                                        $postImage = asset('storage/posts/' . $post->thumbnail);
                                    } elseif ($post->relationLoaded('images') && $post->images->isNotEmpty()) {
                                        $img = $post->images->firstWhere('image') ?? $post->images->first();
                                        if ($img && !empty($img->image)) {
                                            $postImage = asset('storage/posts/' . $img->image);
                                        }
                                    }
                                @endphp

                                <a href="{{ route('blog.show', $post->slug) }}" class="post-card">
                                    @if($postImage)
                                        <img src="{{ $postImage }}" alt="{{ $post->title }}" loading="lazy">
                                    @else
                                        <div style="width:100%;height:130px;background:var(--paper);display:flex;align-items:center;justify-content:center;color:#c7c7c2;font-size:0.75rem;border-radius:4px;margin-bottom:0.55rem;">
                                            بدون تصویر
                                        </div>
                                    @endif
                                    <div class="meta">
                                        {{ $post->published_at?->format('Y/m/d') ?? $post->created_at?->format('Y/m/d') }}
                                    </div>
                                    <h3>{{ $post->title }}</h3>
                                    @if(!empty($post->excerpt))
                                        <p>{{ $post->excerpt }}</p>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @break

            {{-- ═══════ HTML سفارشی ═══════ --}}
            @case('custom_html')
                @if(!empty($section->items))
                    <section class="home-section">
                        {!! $section->items !!}
                    </section>
                @endif
            @break

        @endswitch

    @endforeach

</div>

{{-- ═══════ اسکریپت هیرو ═══════ --}}
<script>
(function () {
    var track = document.getElementById('hero-track');
    if (!track) return;

    var dots = document.querySelectorAll('#hero-dots .hero-dot');
    var slides = track.querySelectorAll('.hero-slide');
    if (slides.length < 2) return;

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

    /* همگام با swipe کاربر */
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

    /* Autoplay */
    function startAutoplay() {
        autoplayTimer = setInterval(function () {
            goTo(current + 1);
        }, 6000);
    }
    function stopAutoplay() {
        clearInterval(autoplayTimer);
    }
    function restartAutoplay() {
        stopAutoplay();
        startAutoplay();
    }

    track.addEventListener('mouseenter', stopAutoplay);
    track.addEventListener('touchstart', stopAutoplay, { passive: true });
    track.addEventListener('mouseleave', startAutoplay);

    startAutoplay();
})();
</script>

@endsection
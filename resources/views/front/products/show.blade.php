@extends('layouts.front')

@section('title', $product->title . ' | ' . config('app.name', 'GP Store'))

@section('content')

@php
    $galleryImages = collect();
    if ($product->thumbnail) $galleryImages->push(asset('storage/products/' . $product->thumbnail));
    if ($product->images->isNotEmpty()) {
        foreach ($product->images as $img) {
            if (!empty($img->image)) $galleryImages->push(asset('storage/products/' . $img->image));
        }
    }
    $galleryImages = $galleryImages->unique()->values();

    $hasDiscount  = !empty($product->discount_price) && $product->discount_price < $product->price;
    $finalPrice   = $hasDiscount ? $product->discount_price : $product->price;
    $discountPct  = $hasDiscount && $product->price > 0
        ? round((($product->price - $product->discount_price) / $product->price) * 100)
        : 0;

    $avgRating    = $averageRating   ?? $product->average_rating ?? null;
    $reviewsTotal = $commentsCount   ?? $product->reviews_count  ?? 0;

    $approvedComments = $product->comments ?? collect();
@endphp

<style>
    .product-page { padding-bottom: 1rem; }

    /* ─── Breadcrumbs ─── */
    .breadcrumbs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.82rem;
        color: var(--muted);
        margin-bottom: 1.75rem;
    }
    .breadcrumbs a { color: var(--muted); }
    .breadcrumbs a:hover { color: var(--accent); text-decoration: none; }
    .breadcrumbs .sep { color: #d4d4d0; }
    .breadcrumbs .current { color: var(--ink); font-weight: 500; }

    /* ─── چیدمان ─── */
    .product-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2.5rem;
        align-items: start;
    }
    @media (max-width: 900px) {
        .product-layout { grid-template-columns: 1fr; gap: 1.5rem; }
    }

    /* ─── گالری ─── */
    .gallery { position: sticky; top: 85px; }
    @media (max-width: 900px) { .gallery { position: static; } }

    .gallery-main {
        position: relative;
        background: var(--surface);
        border-radius: var(--radius-lg);
        overflow: hidden;
        aspect-ratio: 1 / 1;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: zoom-in;
        touch-action: pan-y;
        user-select: none;
    }
    .gallery-main img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        padding: 1.75rem;
        pointer-events: none;
        user-select: none;
        -webkit-user-drag: none;
        transition: opacity 0.15s ease;
    }
    .gallery-main .placeholder {
        color: #c7c7c2;
        font-size: 0.9rem;
    }

    .discount-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: var(--accent);
        color: #fff;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.25rem 0.7rem;
        border-radius: 4px;
        z-index: 5;
    }

    .gallery-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.92);
        color: var(--ink);
        border: 1px solid var(--divider);
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 6;
        padding-bottom: 4px;
        transition: background 0.15s, opacity 0.15s;
        opacity: 0.9;
    }
    .gallery-nav:hover { background: #fff; opacity: 1; }
    .gallery-nav:active { transform: translateY(-50%) scale(0.94); }
    .gallery-nav.prev { right: 10px; }
    .gallery-nav.next { left: 10px; }

    .gallery-dots {
        display: flex;
        justify-content: center;
        gap: 0.35rem;
        margin-top: 0.7rem;
    }
    .gallery-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #d4d4d0;
        border: 0;
        padding: 0;
        cursor: pointer;
        transition: background 0.15s, width 0.2s;
    }
    .gallery-dot.is-active {
        background: var(--accent);
        width: 22px;
        border-radius: 4px;
    }

    .gallery-thumbs {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.85rem;
        overflow-x: auto;
        padding-bottom: 0.25rem;
    }
    .gallery-thumb {
        flex: 0 0 auto;
        width: 66px;
        height: 66px;
        padding: 0.25rem;
        background: var(--surface);
        border: 0;
        border-radius: 4px;
        cursor: pointer;
        overflow: hidden;
        transition: background 0.15s;
    }
    .gallery-thumb img { width: 100%; height: 100%; object-fit: contain; }
    .gallery-thumb.is-active,
    .gallery-thumb:hover { background: var(--accent-light); }

    /* ─── اطلاعات محصول ─── */
    .product-info { display: flex; flex-direction: column; gap: 1.5rem; }

    .product-category {
        font-size: 0.8rem;
        color: var(--muted);
        margin-bottom: 0.35rem;
    }
    .product-title {
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1.6;
        color: var(--ink);
        margin: 0;
    }

    /* ─── نمایش میانگین امتیاز ─── */
    .product-rating {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem 0.55rem;
        font-size: 0.88rem;
        color: var(--muted);
    }
    .product-rating .rating-stars {
        display: inline-flex;
        font-size: 1.05rem;
        line-height: 1;
        gap: 0.05rem;
    }
    .product-rating .star { color: #d4d4d0; }
    .product-rating .star.filled { color: #f59e0b; }
    .product-rating strong { color: var(--ink); font-weight: 700; }
    .product-rating .rating-count { font-size: 0.82rem; }

    /* ─── ویژگی‌ها ─── */
    .features h3 {
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 0.7rem;
    }
    .features ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.55rem;
    }
    .features li {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        font-size: 0.88rem;
        color: #3f3f3f;
        line-height: 1.7;
    }
    .features li::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--accent);
        margin-top: 0.7em;
        flex-shrink: 0;
    }

    /* ─── باکس خرید ─── */
    .buy-box {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .buy-box .price-row {
        display: flex;
        align-items: baseline;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .buy-box del {
        font-size: 0.85rem;
        color: var(--muted);
    }
    .buy-box .price {
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--accent);
        line-height: 1.2;
    }
    .buy-box .price small {
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--muted);
    }
    .btn-cart {
        width: 100%;
        padding: 0.85rem;
        background: var(--accent);
        color: #fff;
        border: 0;
        border-radius: var(--radius);
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-cart:hover { background: var(--accent-dark); }
    .btn-cart:disabled { opacity: 0.7; cursor: wait; }

    .guarantees {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem 1.15rem;
        font-size: 0.82rem;
        color: var(--muted);
        padding-top: 1rem;
        border-top: 1px solid var(--divider);
    }
    .guarantees span::before {
        content: "✓";
        color: var(--accent);
        font-weight: 700;
        margin-left: 0.3rem;
    }

    /* ─── توضیحات و مشخصات ─── */
    .info-section h2 {
        font-size: 1.05rem;
        color: var(--ink);
        margin: 0 0 0.9rem;
        padding-right: 0.9rem;
        position: relative;
    }
    .info-section h2::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.35em;
        bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }

    .description-body {
        position: relative;
        font-size: 0.9rem;
        line-height: 1.9;
        color: #3f3f3f;
        max-height: 7.5em;
        overflow: hidden;
    }
    .description-body.expanded { max-height: none; }
    .description-body:not(.expanded)::after {
        content: "";
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 2.5em;
        background: linear-gradient(to bottom, transparent, var(--paper));
        pointer-events: none;
    }
    .description-toggle {
        margin-top: 0.6rem;
        background: none;
        border: 0;
        color: var(--accent);
        font-size: 0.85rem;
        font-weight: 700;
        padding: 0;
        cursor: pointer;
    }
    .description-toggle:hover { color: var(--accent-dark); text-decoration: underline; }

    .spec-group { margin-bottom: 1.25rem; }
    .spec-group h3 {
        font-size: 0.9rem;
        color: var(--ink);
        font-weight: 700;
        margin: 0 0 0.5rem;
    }
    .spec-row {
        display: grid;
        grid-template-columns: 2fr 3fr;
        gap: 1rem;
        padding: 0.6rem 0;
        border-bottom: 1px solid var(--divider);
        font-size: 0.86rem;
    }
    .spec-row:last-child { border-bottom: 0; }
    .spec-row .key { color: var(--muted); }
    .spec-row .val { color: var(--ink); font-weight: 500; }

    /* ─── نظرات ─── */
    .comments {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid var(--divider);
    }
    .comments > h2 {
        font-size: 1.15rem;
        color: var(--ink);
        margin: 0 0 1.5rem;
        padding-right: 0.9rem;
        position: relative;
    }
    .comments > h2::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.35em;
        bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }
    .comments-layout {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
        align-items: start;
    }
    @media (max-width: 800px) {
        .comments-layout { grid-template-columns: 1fr; }
    }

    /* ─── فرم نظر ─── */
    .comment-form {
        background: var(--surface);
        padding: 1.25rem;
        border-radius: var(--radius-lg);
        position: sticky;
        top: 85px;
    }
    @media (max-width: 800px) { .comment-form { position: static; } }
    .comment-form h3 {
        font-size: 0.95rem;
        margin: 0 0 1rem;
        color: var(--ink);
    }
    .comment-form input[type="text"],
    .comment-form input[type="email"],
    .comment-form textarea {
        width: 100%;
        padding: 0.65rem 0.85rem;
        background: var(--paper);
        border: 0;
        border-radius: var(--radius);
        font-size: 0.88rem;
        margin-bottom: 0.65rem;
        color: var(--ink);
        font-family: inherit;
    }
    .comment-form textarea { resize: vertical; min-height: 110px; }
    .comment-form input:focus,
    .comment-form textarea:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }

    .form-group { margin-bottom: 0.85rem; }
    .form-group > label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 0.35rem;
    }
    .form-group .required { color: #b91c1c; }

    /* ─── ستاره ورودی (بهینه موبایل) ─── */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        gap: 0;
        direction: ltr;
        width: 100%;
        padding: 0.25rem 0;
    }
    .star-rating input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
        width: 1px;
        height: 1px;
    }
    .star-rating label {
        font-size: 1.75rem;
        line-height: 1;
        color: #d4d4d0;
        cursor: pointer;
        user-select: none;
        transition: color 0.15s, transform 0.1s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        min-height: 38px;
        padding: 0.15rem;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }
    .star-rating label:active { transform: scale(0.9); }
    .star-rating input:checked ~ label { color: #f59e0b; }
    .star-rating:hover input:checked ~ label { color: #d4d4d0; }
    .star-rating label:hover,
    .star-rating label:hover ~ label { color: #f59e0b; }

    @media (max-width: 640px) {
        .star-rating label {
            font-size: 2rem;
            min-width: 44px;
            min-height: 44px;
        }
    }

    .field-error {
        display: block;
        font-size: 0.78rem;
        color: #b91c1c;
        margin-top: 0.25rem;
    }

    .comment-form button[type="submit"] {
        width: 100%;
        padding: 0.75rem;
        background: var(--accent);
        color: #fff;
        border: 0;
        border-radius: var(--radius);
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        margin-top: 0.4rem;
        transition: background 0.15s;
    }
    .comment-form button[type="submit"]:hover { background: var(--accent-dark); }
    .comment-form button[type="submit"]:disabled { opacity: 0.6; cursor: wait; }

    /* ─── لیست نظرات ─── */
    .comment-list { display: flex; flex-direction: column; gap: 1rem; }
    .comment-item {
        background: var(--surface);
        padding: 1.1rem 1.25rem;
        border-radius: var(--radius-lg);
    }
    .comment-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.55rem;
        flex-wrap: wrap;
    }
    .comment-author { font-size: 0.9rem; font-weight: 700; color: var(--ink); }
    .comment-date   { font-size: 0.75rem; color: var(--muted); }

    .comment-rating {
        display: inline-flex;
        font-size: 0.9rem;
        line-height: 1;
        margin-bottom: 0.4rem;
        gap: 0.05rem;
    }
    .comment-rating .star { color: #d4d4d0; }
    .comment-rating .star.filled { color: #f59e0b; }

    .comment-body   { font-size: 0.88rem; line-height: 1.8; color: #3f3f3f; margin: 0; }
    .comment-reply {
        margin-top: 0.85rem;
        padding: 0.75rem 1rem;
        background: var(--accent-light);
        border-radius: var(--radius);
    }
    .comment-reply .label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--accent-dark);
        margin-bottom: 0.35rem;
    }
    .comment-reply p { margin: 0; font-size: 0.86rem; color: #1f3f3c; line-height: 1.7; }

    .no-comments {
        text-align: center;
        padding: 2.5rem 1rem;
        background: var(--surface);
        border-radius: var(--radius-lg);
        color: var(--muted);
        font-size: 0.9rem;
    }

    /* ─── محصولات مرتبط ─── */
    .related-products {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid var(--divider);
    }
    .related-products h2 {
        font-size: 1.15rem;
        color: var(--ink);
        margin: 0 0 1.25rem;
        padding-right: 0.9rem;
        position: relative;
        font-weight: 700;
    }
    .related-products h2::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.35em;
        bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }
    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1rem;
    }
    @media (max-width: 640px) {
        .related-products {
            margin-top: 2rem;
            padding-top: 1.5rem;
        }
        .related-products h2 {
            font-size: 1.05rem;
            margin-bottom: 1rem;
        }
        .related-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }
    }

    /* ─── نوار خرید موبایل ─── */
    .mobile-buy-bar { display: none; }
    @media (max-width: 768px) {
        .mobile-buy-bar {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: fixed;
            left: 0; right: 0;
            bottom: 60px;
            background: var(--surface);
            padding: 0.75rem 1rem;
            z-index: 40;
            box-shadow: 0 -1px 0 var(--divider);
        }
        .mobile-buy-bar .price-col { flex: 1; min-width: 0; }
        .mobile-buy-bar del { font-size: 0.72rem; color: var(--muted); display: block; line-height: 1; }
        .mobile-buy-bar .price { font-size: 1.05rem; font-weight: 700; color: var(--accent); }
        .mobile-buy-bar .price small { font-size: 0.72rem; color: var(--muted); font-weight: 500; margin-right: 0.2rem; }
        .mobile-buy-bar form { flex-shrink: 0; width: 150px; }
        .mobile-buy-bar .btn-cart { padding: 0.65rem; font-size: 0.85rem; }
        .mobile-spacer { display: block; height: 65px; }
    }
    .mobile-spacer { display: none; }

    /* ─── لایت‌باکس ─── */
    .lightbox {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.92);
        z-index: 200;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .lightbox.open { display: flex; }
    .lightbox img {
        max-width: 95vw;
        max-height: 85vh;
        object-fit: contain;
    }
    .lightbox-btn {
        position: absolute;
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        border: 0;
        border-radius: 50%;
        font-size: 1.25rem;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
    }
    .lightbox-btn:hover { background: rgba(255, 255, 255, 0.3); }
    .lightbox-close { top: 1rem; left: 1rem; }
    .lightbox-prev  { left: 1rem; top: 50%; transform: translateY(-50%); }
    .lightbox-next  { right: 1rem; top: 50%; transform: translateY(-50%); }

    /* ─── موبایل: تنظیمات ریز ─── */
    @media (max-width: 640px) {
        .product-title { font-size: 1.15rem; }
        .buy-box { padding: 1.15rem; }
        .buy-box .price { font-size: 1.35rem; }
        .gallery-main img { padding: 1rem; }
        .gallery-nav { width: 34px; height: 34px; font-size: 1.25rem; }
        .comments { margin-top: 2rem; padding-top: 1.5rem; }
        .comment-form { padding: 1rem; }
    }
</style>

<div class="product-page">

    {{-- ─── Breadcrumbs ─── --}}
    @if($breadcrumbs->isNotEmpty())
        <nav class="breadcrumbs">
            <a href="{{ url('/') }}">خانه</a>
            @foreach($breadcrumbs as $crumb)
                <span class="sep">/</span>
                <a href="{{ route('categories.show', $crumb->slug) }}">{{ $crumb->title }}</a>
            @endforeach
            <span class="sep">/</span>
            <span class="current">{{ $product->title }}</span>
        </nav>
    @endif

    <div class="product-layout">

        {{-- ─── گالری ─── --}}
        <div class="gallery">
            <div class="gallery-main" id="gallery-main">
                @if($hasDiscount && $discountPct > 0)
                    <span class="discount-badge">{{ $discountPct }}٪ تخفیف</span>
                @endif

                @if($galleryImages->isNotEmpty())
                    <img id="gallery-main-img"
                         src="{{ $galleryImages->first() }}"
                         alt="{{ $product->title }}"
                         draggable="false">

                    @if($galleryImages->count() > 1)
                        <button type="button" class="gallery-nav prev" id="gallery-prev" aria-label="تصویر قبلی">›</button>
                        <button type="button" class="gallery-nav next" id="gallery-next" aria-label="تصویر بعدی">‹</button>
                    @endif
                @else
                    <span class="placeholder">بدون تصویر</span>
                @endif
            </div>

            @if($galleryImages->count() > 1)
                <div class="gallery-dots">
                    @foreach($galleryImages as $index => $img)
                        <button type="button"
                                class="gallery-dot {{ $index === 0 ? 'is-active' : '' }}"
                                data-index="{{ $index }}"
                                aria-label="تصویر {{ $index + 1 }}"></button>
                    @endforeach
                </div>

                <div class="gallery-thumbs">
                    @foreach($galleryImages as $index => $img)
                        <button type="button"
                                class="gallery-thumb {{ $index === 0 ? 'is-active' : '' }}"
                                data-index="{{ $index }}"
                                aria-label="تصویر {{ $index + 1 }}">
                            <img src="{{ $img }}" alt="" draggable="false">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ─── اطلاعات محصول ─── --}}
        <div class="product-info">

            <div>
                @if($product->category)
                    <p class="product-category">{{ $product->category->name ?? $product->category->title }}</p>
                @endif
                <h1 class="product-title">{{ $product->title }}</h1>
            </div>

            {{-- میانگین امتیاز --}}
            @if($avgRating !== null && $avgRating > 0 && $reviewsTotal > 0)
                <div class="product-rating" title="{{ number_format($avgRating, 1) }} از ۵">
                    <span class="rating-stars" dir="ltr">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star {{ $i <= round($avgRating) ? 'filled' : '' }}">★</span>
                        @endfor
                    </span>
                    <strong>{{ number_format($avgRating, 1) }}</strong>
                    <span class="rating-count">({{ number_format($reviewsTotal) }} دیدگاه)</span>
                </div>
            @endif

            @if(isset($product->keyFeatures) && $product->keyFeatures->isNotEmpty())
                <div class="features">
                    <h3>ویژگی‌های اصلی</h3>
                    <ul>
                        @foreach($product->keyFeatures as $feature)
                            <li>{{ $feature->title }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- باکس خرید --}}
            <div class="buy-box">
                <div class="price-row">
                    @if($hasDiscount)
                        <del>{{ number_format($product->price) }} تومان</del>
                    @endif
                    <div class="price">
                        {{ number_format($finalPrice) }}
                        <small>تومان</small>
                    </div>
                </div>

                <form action="{{ route('cart.add', $product) }}" method="POST"
                      onsubmit="var b=this.querySelector('button');b.disabled=true;b.textContent='در حال افزودن...';">
                    @csrf
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" class="btn-cart">افزودن به سبد خرید</button>
                </form>

                @if(isset($guarantees) && $guarantees->isNotEmpty())
                    <div class="guarantees">
                        @foreach($guarantees->take(3) as $guarantee)
                            <span>{{ $guarantee->title }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- توضیحات --}}
            @if($product->description)
                <div class="info-section">
                    <h2>معرفی محصول</h2>
                    <div class="description-body" id="description-body">
                        {!! $product->description !!}
                    </div>
                    <button type="button" class="description-toggle" id="description-toggle"
                            onclick="toggleDescription()">
                        مشاهده بیشتر
                    </button>
                </div>
            @endif

            {{-- مشخصات فنی --}}
            @if(isset($product->specGroups) && $product->specGroups->isNotEmpty())
                <div class="info-section">
                    <h2>مشخصات فنی</h2>
                    @foreach($product->specGroups as $group)
                        <div class="spec-group">
                            <h3>{{ $group->title }}</h3>
                            @foreach($group->items as $spec)
                                <div class="spec-row">
                                    <span class="key">{{ $spec->title }}</span>
                                    <span class="val">{{ $spec->value }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

    {{-- ─── نظرات کاربران ─── --}}
    <section class="comments">
        <h2>نظرات کاربران</h2>

        <div class="comments-layout">

            {{-- فرم ثبت نظر --}}
            <div class="comment-form">
                <h3>ثبت دیدگاه</h3>
                <form method="POST" action="{{ route('products.comment.store', $product->id) }}"
                      onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='در حال ارسال...';">
                    @csrf

                    @guest
                        <input type="text" name="name" value="{{ old('name') }}"
                               placeholder="نام شما" required>
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="ایمیل (اختیاری)" dir="ltr">
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    @endguest

                    {{-- ستاره امتیاز --}}
                    <div class="form-group">
                        <label>امتیاز شما به این محصول <span class="required">*</span></label>
                        <div class="star-rating" dir="ltr">
                            <input type="radio" id="rating-5" name="rating" value="5" required
                                   @checked(old('rating') == 5)>
                            <label for="rating-5" title="۵ ستاره">★</label>

                            <input type="radio" id="rating-4" name="rating" value="4"
                                   @checked(old('rating') == 4)>
                            <label for="rating-4" title="۴ ستاره">★</label>

                            <input type="radio" id="rating-3" name="rating" value="3"
                                   @checked(old('rating') == 3)>
                            <label for="rating-3" title="۳ ستاره">★</label>

                            <input type="radio" id="rating-2" name="rating" value="2"
                                   @checked(old('rating') == 2)>
                            <label for="rating-2" title="۲ ستاره">★</label>

                            <input type="radio" id="rating-1" name="rating" value="1"
                                   @checked(old('rating') == 1)>
                            <label for="rating-1" title="۱ ستاره">★</label>
                        </div>
                        @error('rating')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <textarea name="message" rows="4" required
                              placeholder="نظر خود را بنویسید...">{{ old('message') }}</textarea>
                    @error('message')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                    <button type="submit">ثبت دیدگاه</button>
                </form>
            </div>

            {{-- لیست نظرات --}}
            <div class="comment-list">
                @forelse($approvedComments as $comment)
                    <div class="comment-item">
                        <div class="comment-head">
                            <span class="comment-author">
                                {{ $comment->user->name ?? $comment->name ?? 'کاربر' }}
                            </span>
                            <span class="comment-date">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>

                        @if($comment->rating)
                            <div class="comment-rating" dir="ltr" title="{{ $comment->rating }} از ۵">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="star {{ $i <= $comment->rating ? 'filled' : '' }}">★</span>
                                @endfor
                            </div>
                        @endif

                        <p class="comment-body">{{ $comment->message }}</p>

                        @if(isset($comment->approvedReplies) && $comment->approvedReplies->isNotEmpty())
                            @foreach($comment->approvedReplies as $reply)
                                <div class="comment-reply">
                                    <span class="label">پاسخ فروشگاه</span>
                                    <p>{{ $reply->message }}</p>
                                </div>
                            @endforeach
                        @endif
                    </div>
                @empty
                    <div class="no-comments">هنوز نظری برای این محصول ثبت نشده است.</div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- ─── محصولات مرتبط ─── --}}
    @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
        <section class="related-products">
            <h2>محصولات مرتبط</h2>
            <div class="related-grid">
                @foreach($relatedProducts as $related)
                    <x-front.product-card :product="$related" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ─── نوار خرید موبایل ─── --}}
    <div class="mobile-buy-bar">
        <div class="price-col">
            @if($hasDiscount)
                <del>{{ number_format($product->price) }}</del>
            @endif
            <div class="price">
                {{ number_format($finalPrice) }}<small>تومان</small>
            </div>
        </div>
        <form action="{{ route('cart.add', $product) }}" method="POST"
              onsubmit="var b=this.querySelector('button');b.disabled=true;b.textContent='صبر...';">
            @csrf
            <input type="hidden" name="qty" value="1">
            <button type="submit" class="btn-cart">افزودن به سبد</button>
        </form>
    </div>
    <div class="mobile-spacer"></div>

</div>

{{-- ─── لایت‌باکس ─── --}}
@if($galleryImages->isNotEmpty())
    <div class="lightbox" id="lightbox">
        <button type="button" class="lightbox-btn lightbox-close" onclick="closeLightbox()" aria-label="بستن">✕</button>
        @if($galleryImages->count() > 1)
            <button type="button" class="lightbox-btn lightbox-prev" onclick="lightboxPrev()" aria-label="قبلی">›</button>
            <button type="button" class="lightbox-btn lightbox-next" onclick="lightboxNext()" aria-label="بعدی">‹</button>
        @endif
        <img id="lightbox-img" src="{{ $galleryImages->first() }}" alt="{{ $product->title }}">
    </div>
@endif

<script>
(function () {
    'use strict';

    /* ═══════ گالری ورق‌خورنده ═══════ */
    var images = @json($galleryImages->toArray());
    var currentIndex = 0;

    var mainEl    = document.getElementById('gallery-main');
    var mainImg   = document.getElementById('gallery-main-img');
    var thumbs    = document.querySelectorAll('.gallery-thumb');
    var dots      = document.querySelectorAll('.gallery-dot');
    var prevBtn   = document.getElementById('gallery-prev');
    var nextBtn   = document.getElementById('gallery-next');

    var startX = 0, startY = 0, isDragging = false, didSwipe = false;
    var SWIPE_THRESHOLD = 40;

    function render() {
        if (!mainImg) return;
        mainImg.src = images[currentIndex];

        thumbs.forEach(function (t, i) {
            t.classList.toggle('is-active', i === currentIndex);
        });
        dots.forEach(function (d, i) {
            d.classList.toggle('is-active', i === currentIndex);
        });

        if (thumbs[currentIndex]) {
            thumbs[currentIndex].scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
                inline: 'center',
            });
        }

        if (lightbox && lightbox.classList.contains('open')) {
            document.getElementById('lightbox-img').src = images[currentIndex];
        }
    }

    function goTo(index) {
        if (!images.length) return;
        currentIndex = ((index % images.length) + images.length) % images.length;
        render();
    }
    function next() { goTo(currentIndex + 1); }
    function prev() { goTo(currentIndex - 1); }

    if (prevBtn) prevBtn.addEventListener('click', function (e) { e.stopPropagation(); prev(); });
    if (nextBtn) nextBtn.addEventListener('click', function (e) { e.stopPropagation(); next(); });

    thumbs.forEach(function (t) {
        t.addEventListener('click', function (e) {
            e.stopPropagation();
            goTo(parseInt(this.dataset.index, 10));
        });
    });
    dots.forEach(function (d) {
        d.addEventListener('click', function (e) {
            e.stopPropagation();
            goTo(parseInt(this.dataset.index, 10));
        });
    });

    /* Swipe موبایل */
    if (mainEl) {
        mainEl.addEventListener('touchstart', function (e) {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
            isDragging = true;
            didSwipe = false;
        }, { passive: true });

        mainEl.addEventListener('touchmove', function (e) {
            if (!isDragging) return;
            var dx = e.touches[0].clientX - startX;
            var dy = e.touches[0].clientY - startY;
            if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 8) {
                e.preventDefault();
            }
        }, { passive: false });

        mainEl.addEventListener('touchend', function (e) {
            if (!isDragging) return;
            isDragging = false;
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > SWIPE_THRESHOLD) {
                didSwipe = true;
                if (dx > 0) prev(); else next();
            }
        }, { passive: true });

        /* Swipe دسکتاپ */
        var mouseStartX = 0;
        var isMouseDown = false;
        mainEl.addEventListener('mousedown', function (e) {
            if (e.button !== 0) return;
            mouseStartX = e.clientX;
            isMouseDown = true;
            didSwipe = false;
        });
        mainEl.addEventListener('mouseup', function (e) {
            if (!isMouseDown) return;
            isMouseDown = false;
            var dx = e.clientX - mouseStartX;
            if (Math.abs(dx) > SWIPE_THRESHOLD) {
                didSwipe = true;
                if (dx > 0) prev(); else next();
            }
        });

        mainEl.addEventListener('click', function () {
            if (didSwipe) { didSwipe = false; return; }
            openLightbox();
        });
    }

    /* ═══════ لایت‌باکس ═══════ */
    var lightbox = document.getElementById('lightbox');
    var lightboxImg = document.getElementById('lightbox-img');

    window.openLightbox = function () {
        if (!lightbox || !images.length) return;
        lightboxImg.src = images[currentIndex];
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
    };
    window.closeLightbox = function () {
        if (!lightbox) return;
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
    };
    window.lightboxPrev = function () {
        prev();
        lightboxImg.src = images[currentIndex];
    };
    window.lightboxNext = function () {
        next();
        lightboxImg.src = images[currentIndex];
    };

    if (lightbox) {
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', function (e) {
            if (!lightbox.classList.contains('open')) return;
            if (e.key === 'Escape')     closeLightbox();
            if (e.key === 'ArrowLeft')  lightboxNext();
            if (e.key === 'ArrowRight') lightboxPrev();
        });
    }

    /* ═══════ توضیحات ═══════ */
    var desc = document.getElementById('description-body');
    var descBtn = document.getElementById('description-toggle');
    if (desc && descBtn) {
        window.toggleDescription = function () {
            var expanded = desc.classList.toggle('expanded');
            descBtn.textContent = expanded ? 'بستن' : 'مشاهده بیشتر';
        };
    }
})();
</script>

@endsection
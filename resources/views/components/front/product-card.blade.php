@props(['product', 'showActions' => true])

@once
<style>
    /* ─── کارت محصول ─── */
    .pc-card {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        transition: background 0.15s;
    }
    .pc-card:hover { background: #fefdfb; }

    .pc-link { display: block; color: inherit; }
    .pc-link:hover { text-decoration: none; }

    /* ─── تصویر ─── */
    .pc-image {
        position: relative;
        width: 100%;
        height: 175px;
        background: var(--paper);
        border-radius: 4px;
        margin-bottom: 0.65rem;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pc-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        padding: 0.5rem;
    }
    .pc-image .pc-placeholder {
        color: #c7c7c2;
        font-size: 0.8rem;
    }

    .pc-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.15rem 0.5rem;
        border-radius: 4px;
        z-index: 2;
    }
    .pc-badge.pc-discount { background: var(--accent); }
    .pc-badge.pc-out      { background: #6b7280; }

    /* ─── میانگین امتیاز ─── */
    .pc-rating {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.74rem;
        color: var(--muted);
        margin-bottom: 0.4rem;
        line-height: 1;
    }
    .pc-stars {
        display: inline-flex;
        font-size: 0.85rem;
        line-height: 1;
        direction: ltr;
    }
    .pc-stars .star { color: #d4d4d0; }
    .pc-stars .star.filled { color: #f59e0b; }
    .pc-rating .avg { color: var(--ink); font-weight: 700; }

    /* ─── دسته و عنوان ─── */
    .pc-category {
        font-size: 0.72rem;
        color: var(--muted);
        margin-bottom: 0.3rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pc-title {
        font-size: 0.88rem;
        line-height: 1.55;
        margin: 0 0 0.65rem;
        min-height: 2.7em;
        color: var(--ink);
        transition: color 0.15s;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .pc-card:hover .pc-title { color: var(--accent); }

    /* ─── قیمت ─── */
    .pc-price-row {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        margin-bottom: 0.65rem;
    }
    .pc-old-price {
        font-size: 0.76rem;
        color: var(--muted);
        text-decoration: line-through;
        line-height: 1;
        margin-bottom: 0.15rem;
    }
    .pc-price {
        font-size: 0.98rem;
        font-weight: 700;
        color: var(--accent);
        line-height: 1.2;
    }
    .pc-price small {
        font-size: 0.72rem;
        font-weight: 500;
        color: var(--muted);
        margin-right: 0.15rem;
    }

    /* ─── دکمه‌ها ─── */
    .pc-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.4rem;
    }
    .pc-btn-view {
        padding: 0.5rem;
        text-align: center;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--accent);
        background: var(--paper);
        border-radius: var(--radius);
        transition: background 0.15s, color 0.15s;
    }
    .pc-btn-view:hover {
        background: var(--accent-light);
        color: var(--accent-dark);
        text-decoration: none;
    }

    .pc-add-form { display: block; margin: 0; }
    .pc-btn-add {
        width: 100%;
        padding: 0.5rem;
        background: var(--accent);
        color: #fff;
        border: 0;
        border-radius: var(--radius);
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.15s;
    }
    .pc-btn-add:hover { background: var(--accent-dark); }
    .pc-btn-add:disabled { opacity: 0.6; cursor: wait; }

    @media (max-width: 640px) {
        .pc-image { height: 140px; }
        .pc-actions { grid-template-columns: 1fr; }
    }
</style>
@endonce

@php
    $hasDiscount = !empty($product->discount_price)
                && $product->discount_price < $product->price;

    $finalPrice = $hasDiscount ? $product->discount_price : $product->price;

    $firstImage = $product->images?->first()?->url
        ?? ($product->thumbnail ? asset('storage/products/' . $product->thumbnail) : null);

    $avgRating    = $product->average_rating ?? null;
    $reviewsCount = (int) ($product->reviews_count ?? 0);
    $filledStars  = $avgRating ? (int) round($avgRating) : 0;

    $inStock   = (bool) ($product->is_available ?? ($product->is_active && $product->stock > 0));
    $productUrl = route('products.show', $product->slug);
@endphp

<article {{ $attributes->merge(['class' => 'pc-card']) }}>

    {{-- تصویر --}}
    <a href="{{ $productUrl }}" class="pc-link">
        <div class="pc-image">
            @if(!$inStock)
                <span class="pc-badge pc-out">ناموجود</span>
            @elseif($hasDiscount && $product->price > 0)
                <span class="pc-badge pc-discount">
                    {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                </span>
            @endif

            @if($firstImage)
                <img src="{{ $firstImage }}" alt="{{ $product->title }}" loading="lazy">
            @else
                <span class="pc-placeholder">بدون تصویر</span>
            @endif
        </div>
    </a>

    {{-- میانگین امتیاز --}}
    @if($avgRating !== null && $avgRating > 0 && $reviewsCount > 0)
        <div class="pc-rating" title="{{ number_format($avgRating, 1) }} از ۵">
            <span class="pc-stars">
                @for($i = 1; $i <= 5; $i++)
                    <span class="star {{ $i <= $filledStars ? 'filled' : '' }}">★</span>
                @endfor
            </span>
            <span class="avg">{{ number_format($avgRating, 1) }}</span>
            <span>({{ number_format($reviewsCount) }})</span>
        </div>
    @endif

    {{-- دسته --}}
    @if($product->category)
        <div class="pc-category">{{ $product->category->name ?? $product->category->title }}</div>
    @endif

    {{-- عنوان --}}
    <a href="{{ $productUrl }}" class="pc-link">
        <h3 class="pc-title">{{ $product->title }}</h3>
    </a>

    {{-- قیمت --}}
    <div class="pc-price-row">
        @if($hasDiscount)
            <del class="pc-old-price">{{ number_format($product->price) }}</del>
        @endif
        <div class="pc-price">
            {{ number_format($finalPrice) }} <small>تومان</small>
        </div>
    </div>

    {{-- دکمه‌ها --}}
    @if($showActions)
        <div class="pc-actions">
            <a href="{{ $productUrl }}" class="pc-btn-view">مشاهده</a>

            @if($inStock)
                <form action="{{ route('cart.add', $product) }}" method="POST"
                      class="pc-add-form"
                      onsubmit="var b=this.querySelector('button');b.disabled=true;b.textContent='صبر...';">
                    @csrf
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" class="pc-btn-add">افزودن</button>
                </form>
            @else
                <button type="button" class="pc-btn-add" disabled>ناموجود</button>
            @endif
        </div>
    @endif

</article>
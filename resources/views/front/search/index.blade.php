@extends('layouts.front')

@section('title', 'جستجو: ' . $q)

@section('content')

<style>
    .search-page { padding: 1.75rem 0 1rem; }

    /* ─── سر صفحه ─── */
    .page-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }
    .page-head h1 {
        font-size: 1.3rem;
        color: var(--ink);
        margin: 0;
        padding-right: 0.9rem;
        position: relative;
        font-weight: 700;
    }
    .page-head h1::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.35em;
        bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }
    .page-head h1 .query {
        color: var(--accent);
        font-weight: 700;
    }
    .page-head .count {
        font-size: 0.82rem;
        color: var(--muted);
    }

    /* ─── دکمه فیلتر موبایل ─── */
    .filters-toggle {
        display: none;
        width: 100%;
        padding: 0.75rem 1rem;
        background: var(--surface);
        color: var(--accent);
        border: 0;
        border-radius: var(--radius);
        font-size: 0.9rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-align: right;
        transition: background 0.15s;
    }
    .filters-toggle:hover { background: var(--accent-light); }
    .filters-toggle::after { content: "▾"; float: left; font-size: 0.85rem; opacity: 0.7; }
    .filters-toggle.open::after { content: "▴"; }

    /* ─── چیدمان ─── */
    .search-layout {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 1.75rem;
        align-items: start;
    }
    @media (max-width: 900px) {
        .search-layout { grid-template-columns: 1fr; }
    }

    /* ─── پنل فیلتر ─── */
    .filters-panel {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        position: sticky;
        top: 85px;
    }
    @media (max-width: 900px) {
        .filters-panel {
            position: static;
            display: none;
            margin-bottom: 1.25rem;
        }
        .filters-panel.open { display: block; }
    }

    .filters-panel h3 {
        font-size: 0.95rem;
        color: var(--ink);
        margin: 0 0 1.1rem;
        padding-bottom: 0.7rem;
        border-bottom: 1px solid var(--divider);
    }

    .filter-group { margin-bottom: 1.1rem; }
    .filter-group label {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 0.45rem;
    }
    .filter-group input[type="number"],
    .filter-group select {
        width: 100%;
        padding: 0.55rem 0.8rem;
        background: var(--paper);
        border: 0;
        border-radius: var(--radius);
        font-size: 0.86rem;
        color: var(--ink);
        font-family: inherit;
    }
    .filter-group input[type="number"]:focus,
    .filter-group select:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }
    .filter-group input::placeholder { color: #a8a8a4; }

    .price-range {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.4rem;
    }

    .checkbox-row {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        font-size: 0.86rem;
        color: #3f3f3f;
        cursor: pointer;
        margin-bottom: 1.1rem;
    }
    .checkbox-row input {
        width: 15px;
        height: 15px;
        accent-color: var(--accent);
    }

    .filter-actions {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--divider);
    }
    .btn-apply {
        width: 100%;
        padding: 0.6rem;
        background: var(--accent);
        color: #fff;
        border: 0;
        border-radius: var(--radius);
        font-size: 0.86rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-apply:hover { background: var(--accent-dark); }
    .btn-reset {
        display: block;
        text-align: center;
        color: var(--muted);
        font-size: 0.8rem;
        padding: 0.35rem 0;
        transition: color 0.15s;
    }
    .btn-reset:hover { color: var(--accent); text-decoration: none; }

    /* ─── شبکه محصولات (استایل کارت‌ها در کامپوننت) ─── */
    .grid-products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1.1rem;
    }

    /* ─── صفحه‌بندی ─── */
    .pagination-wrap {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--divider);
    }
    .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        align-items: center;
        justify-content: center;
    }
    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 0.7rem;
        background: var(--surface);
        color: var(--ink);
        border-radius: var(--radius);
        font-size: 0.84rem;
        font-weight: 500;
        transition: background 0.15s, color 0.15s;
    }
    .page-btn:hover {
        background: var(--accent-light);
        color: var(--accent-dark);
        text-decoration: none;
    }
    .page-btn.current {
        background: var(--accent);
        color: #fff;
        font-weight: 700;
    }
    .page-btn.disabled {
        color: var(--muted);
        opacity: 0.5;
        pointer-events: none;
    }

    /* ─── حالت خالی ─── */
    .empty-state {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 3rem 1.5rem;
        text-align: center;
    }
    .empty-state .empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--accent-light);
        color: var(--accent);
        margin-bottom: 1rem;
    }
    .empty-state p {
        color: var(--muted);
        font-size: 0.92rem;
        margin: 0 0 1rem;
    }
    .empty-state .btn-reset-inline {
        display: inline-block;
        color: var(--accent);
        font-size: 0.85rem;
        font-weight: 700;
    }
    .empty-state .btn-reset-inline:hover { color: var(--accent-dark); }

    @media (max-width: 640px) {
        .grid-products {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.85rem;
        }
        .page-head h1 { font-size: 1.1rem; }
    }
    @media (max-width: 900px) {
        .filters-toggle { display: block; }
    }
</style>

<div class="search-page">

    {{-- ─── سر صفحه ─── --}}
    <div class="page-head">
        <h1>نتایج جستجو برای «<span class="query">{{ $q }}</span>»</h1>
        <span class="count">{{ $products->total() }} محصول یافت شد</span>
    </div>

    {{-- ─── دکمه فیلتر موبایل ─── --}}
    <button type="button" class="filters-toggle" id="filtersToggle" onclick="toggleFilters(this)">
        فیلترها و مرتب‌سازی
    </button>

    <div class="search-layout">

        {{-- ─── پنل فیلتر ─── --}}
        <aside class="filters-panel" id="filtersPanel">
            <form method="GET" action="{{ route('search') }}">
                <input type="hidden" name="q" value="{{ $q }}">

                <h3>فیلترها</h3>

                {{-- دسته‌بندی --}}
                @if($categories->isNotEmpty())
                    <div class="filter-group">
                        <label for="filter-category">دسته‌بندی</label>
                        <select name="category" id="filter-category">
                            <option value="">همه</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>
                                    {{ $cat->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                {{-- بازه قیمت --}}
                <div class="filter-group">
                    <label>بازه قیمت (تومان)</label>
                    <div class="price-range">
                        <input type="number" name="min_price" min="0"
                               value="{{ request('min_price') }}"
                               placeholder="از {{ number_format($priceRange->min_price ?? 0) }}">
                        <input type="number" name="max_price" min="0"
                               value="{{ request('max_price') }}"
                               placeholder="تا {{ number_format($priceRange->max_price ?? 999999) }}">
                    </div>
                </div>

                {{-- فقط کالاهای موجود --}}
                <label class="checkbox-row">
                    <input type="checkbox" name="in_stock" value="1"
                           {{ request('in_stock') ? 'checked' : '' }}>
                    فقط کالاهای موجود
                </label>

                {{-- مرتب‌سازی --}}
                <div class="filter-group">
                    <label for="filter-sort">مرتب‌سازی</label>
                    <select name="sort" id="filter-sort">
                        <option value="latest"     @selected(request('sort') === 'latest')>جدیدترین</option>
                        <option value="price_asc"  @selected(request('sort') === 'price_asc')>ارزان‌ترین</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>گران‌ترین</option>
                        <option value="popular"    @selected(request('sort') === 'popular')>پربازدیدترین</option>
                    </select>
                </div>

                {{-- دکمه‌ها --}}
                <div class="filter-actions">
                    <button type="submit" class="btn-apply">اعمال فیلتر</button>
                    <a href="{{ route('search', ['q' => $q]) }}" class="btn-reset">
                        حذف فیلترها
                    </a>
                </div>
            </form>
        </aside>

        {{-- ─── نتایج ─── --}}
        <div>

            @if($products->count())

                <div class="grid-products">
                    @foreach($products as $product)
                        <x-front.product-card :product="$product" />
                    @endforeach
                </div>

                {{-- ─── صفحه‌بندی ─── --}}
                @if($products->hasPages())
                    <div class="pagination-wrap">
                        <nav class="pagination" aria-label="صفحه‌بندی">
                            @if($products->onFirstPage())
                                <span class="page-btn disabled">قبلی</span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="page-btn">قبلی</a>
                            @endif

                            @foreach(
                                $products->getUrlRange(
                                    max(1, $products->currentPage() - 2),
                                    min($products->lastPage(), $products->currentPage() + 2)
                                ) as $page => $url
                            )
                                @if($page == $products->currentPage())
                                    <span class="page-btn current">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="page-btn">بعدی</a>
                            @else
                                <span class="page-btn disabled">بعدی</span>
                            @endif
                        </nav>
                    </div>
                @endif

            @else

                <div class="empty-state">
                    <div class="empty-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </div>
                    <p>نتیجه‌ای برای «{{ $q }}» پیدا نشد.</p>
                    <a href="{{ route('search', ['q' => $q]) }}" class="btn-reset-inline">
                        حذف فیلترها
                    </a>
                </div>

            @endif

        </div>

    </div>

</div>

<script>
    function toggleFilters(btn) {
        var panel = document.getElementById('filtersPanel');
        var open = panel.classList.toggle('open');
        btn.classList.toggle('open', open);
    }
</script>

@endsection
@extends('layouts.front')

@section('title', 'محصولات | ' . config('app.name', 'GP Store'))

@section('content')

<style>
    /* ─── سر صفحه ─── */
    .page-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--divider);
        margin-bottom: 1.5rem;
    }
    .page-head h1 {
        font-size: 1.25rem;
        color: var(--ink);
        position: relative;
        padding-right: 0.9rem;
        margin: 0;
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
    .filters-toggle::after {
        content: "▾";
        float: left;
        font-size: 0.85rem;
        opacity: 0.7;
    }
    .filters-toggle.open::after { content: "▴"; }

    /* ─── پنل فیلتر ─── */
    .filters-panel {
        background: var(--surface);
        padding: 1.25rem 1.5rem;
        border-radius: var(--radius);
        margin-bottom: 1.75rem;
    }
    .filters-form {
        display: grid;
        grid-template-columns: 1fr 1.4fr 1fr auto;
        gap: 1rem;
        align-items: end;
    }
    .filter-group label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 0.4rem;
    }
    .filter-group select,
    .filter-group input {
        width: 100%;
        padding: 0.6rem 0.85rem;
        background: var(--paper);
        border: 0;
        border-radius: var(--radius);
        font-size: 0.88rem;
        color: var(--ink);
        font-family: inherit;
    }
    .filter-group select:focus,
    .filter-group input:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }
    .price-range {
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .price-range > span {
        color: var(--muted);
        font-weight: 700;
        padding: 0 0.15rem;
    }
    .filter-actions {
        display: flex;
        gap: 0.5rem;
    }
    .btn-apply {
        padding: 0.65rem 1.25rem;
        background: var(--accent);
        color: #fff;
        border: 0;
        border-radius: var(--radius);
        font-size: 0.88rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-apply:hover { background: var(--accent-dark); }
    .btn-reset {
        padding: 0.65rem 0.95rem;
        background: var(--paper);
        color: var(--muted);
        border-radius: var(--radius);
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        transition: background 0.15s, color 0.15s;
    }
    .btn-reset:hover {
        background: #ececea;
        color: var(--ink);
        text-decoration: none;
    }

    /* ─── شبکه محصولات ─── */
    .grid-products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
        gap: 1.1rem;
    }

    /* ─── صفحه‌بندی ─── */
    .pagination-wrap {
        display: flex;
        justify-content: center;
        margin-top: 2.25rem;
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
        min-width: 38px;
        height: 38px;
        padding: 0 0.75rem;
        background: var(--surface);
        color: var(--ink);
        border-radius: var(--radius);
        font-size: 0.86rem;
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
        padding: 3rem 1.5rem;
        border-radius: var(--radius-lg);
        text-align: center;
    }
    .empty-state h3 {
        font-size: 1rem;
        color: var(--ink);
        margin-bottom: 0.5rem;
    }
    .empty-state p {
        color: var(--muted);
        font-size: 0.88rem;
        margin: 0 0 1.25rem;
    }
    .empty-state .btn-reset { display: inline-flex; }

    /* ─── ریسپانسیو ─── */
    @media (max-width: 768px) {
        .filters-toggle { display: block; }
        .filters-panel { display: none; }
        .filters-panel.open { display: block; }
        .filters-form { grid-template-columns: 1fr; }
        .filter-actions { flex-direction: column; }
        .filter-actions button,
        .filter-actions a {
            width: 100%;
            justify-content: center;
            text-align: center;
        }
    }
    @media (max-width: 640px) {
        .grid-products {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.85rem;
        }
    }
</style>

<div class="products-page">

    {{-- ─── سر صفحه ─── --}}
    <div class="page-head">
        <h1>همه محصولات</h1>
        <span class="count">نمایش {{ $products->total() }} کالا</span>
    </div>

    {{-- ─── دکمه فیلتر موبایل ─── --}}
    <button type="button" class="filters-toggle" id="filtersToggle" onclick="toggleFilters(this)">
        فیلتر و مرتب‌سازی
    </button>

    {{-- ─── پنل فیلتر ─── --}}
    <div class="filters-panel" id="filtersPanel">
        <form method="GET" action="{{ url()->current() }}" class="filters-form">

            <div class="filter-group">
                <label for="filter-category">دسته‌بندی</label>
                <select name="category" id="filter-category">
                    <option value="">همه دسته‌ها</option>
                    @isset($categories)
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>
                                {{ $cat->name ?? $cat->title }}
                            </option>
                        @endforeach
                    @endisset
                </select>
            </div>

            <div class="filter-group">
                <label>محدوده قیمت (تومان)</label>
                <div class="price-range">
                    <input type="number" name="min_price" placeholder="از" min="0"
                           value="{{ request('min_price') }}">
                    <span>—</span>
                    <input type="number" name="max_price" placeholder="تا" min="0"
                           value="{{ request('max_price') }}">
                </div>
            </div>

            <div class="filter-group">
                <label for="filter-sort">مرتب‌سازی</label>
                <select name="sort" id="filter-sort">
                    <option value="latest"    @selected(request('sort') === 'latest' || !request('sort'))>جدیدترین</option>
                    <option value="cheapest"  @selected(request('sort') === 'cheapest')>ارزان‌ترین</option>
                    <option value="expensive" @selected(request('sort') === 'expensive')>گران‌ترین</option>
                    <option value="popular"   @selected(request('sort') === 'popular')>محبوب‌ترین</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-apply">اعمال</button>
                <a href="{{ url()->current() }}" class="btn-reset">حذف فیلترها</a>
            </div>

        </form>
    </div>

    {{-- ─── لیست محصولات ─── --}}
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
            <h3>کالایی یافت نشد</h3>
            <p>در حال حاضر محصولی با این فیلترها وجود ندارد.</p>
            <a href="{{ url()->current() }}" class="btn-reset">حذف فیلترها</a>
        </div>

    @endif

</div>

<script>
    function toggleFilters(btn) {
        var panel = document.getElementById('filtersPanel');
        var open = panel.classList.toggle('open');
        btn.classList.toggle('open', open);
    }
</script>

@endsection
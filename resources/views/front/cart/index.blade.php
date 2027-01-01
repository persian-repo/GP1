@extends('layouts.front')

@section('title', 'سبد خرید | ' . config('app.name', 'GP Store'))

@section('content')

<style>
    .cart-page { max-width: 1000px; margin: 0 auto; padding: 2rem 0 1rem; }

    /* ─── عنوان صفحه ─── */
    .page-title {
        font-size: 1.3rem;
        color: var(--ink);
        margin: 0 0 1.75rem;
        padding-right: 0.9rem;
        position: relative;
        font-weight: 700;
    }
    .page-title::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.35em;
        bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }

    /* ─── چیدمان ─── */
    .cart-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 1.5rem;
        align-items: start;
    }
    @media (max-width: 800px) {
        .cart-layout { grid-template-columns: 1fr; }
    }

    .cart-items {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* ─── کارت آیتم ─── */
    .cart-item {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1rem;
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .item-image {
        width: 96px;
        height: 96px;
        flex-shrink: 0;
        border-radius: var(--radius);
        background: var(--paper);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c7c7c2;
        font-size: 0.75rem;
    }
    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-info { flex: 1; min-width: 0; }

    .item-title {
        display: block;
        font-weight: 700;
        color: var(--ink);
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        transition: color 0.15s;
    }
    .item-title:hover { color: var(--accent); text-decoration: none; }

    .item-variant {
        font-size: 0.78rem;
        color: var(--muted);
        margin: 0 0 0.25rem;
    }
    .item-unit-price {
        font-size: 0.85rem;
        color: var(--muted);
        margin: 0 0 0.55rem;
    }

    /* ─── کنترل تعداد ─── */
    .qty-control {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .qty-btn {
        width: 30px;
        height: 30px;
        background: var(--paper);
        border: 0;
        border-radius: var(--radius);
        font-size: 1rem;
        font-weight: 700;
        color: var(--ink);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s, color 0.15s;
    }
    .qty-btn:hover:not(:disabled) {
        background: var(--accent-light);
        color: var(--accent-dark);
    }
    .qty-btn:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
    .qty-value {
        min-width: 32px;
        text-align: center;
        font-weight: 700;
        color: var(--ink);
        font-size: 0.95rem;
    }

    /* ─── ستون راست آیتم ─── */
    .item-actions {
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }
    .item-total {
        font-weight: 700;
        color: var(--accent);
        font-size: 0.95rem;
        margin: 0;
        white-space: nowrap;
    }
    .remove-btn {
        background: none;
        border: 0;
        color: var(--muted);
        font-size: 0.78rem;
        cursor: pointer;
        padding: 0;
        transition: color 0.15s;
    }
    .remove-btn:hover { color: #b91c1c; }

    /* ─── خلاصه سفارش ─── */
    .cart-summary { position: sticky; top: 85px; }
    @media (max-width: 800px) { .cart-summary { position: static; } }

    .summary-card {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
    }
    .summary-card h3 {
        font-size: 1rem;
        color: var(--ink);
        margin: 0 0 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--divider);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.88rem;
        color: var(--muted);
        margin-bottom: 0.75rem;
    }
    .summary-row.total {
        padding-top: 0.9rem;
        border-top: 1px solid var(--divider);
        color: var(--ink);
        font-weight: 700;
        font-size: 1rem;
        margin-top: 0.5rem;
        margin-bottom: 1.25rem;
    }
    .summary-row.total span:last-child { color: var(--accent); }

    .btn-checkout {
        display: block;
        width: 100%;
        padding: 0.8rem;
        background: var(--accent);
        color: #fff;
        text-align: center;
        border-radius: var(--radius);
        font-size: 0.92rem;
        font-weight: 700;
        transition: background 0.15s;
        margin-bottom: 0.5rem;
    }
    .btn-checkout:hover {
        background: var(--accent-dark);
        color: #fff;
        text-decoration: none;
    }

    .link-continue {
        display: block;
        text-align: center;
        color: var(--muted);
        font-size: 0.82rem;
        padding: 0.5rem 0;
        transition: color 0.15s;
    }
    .link-continue:hover { color: var(--accent); text-decoration: none; }

    /* ─── سبد خالی ─── */
    .empty-cart {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 3rem 1.5rem;
        text-align: center;
    }
    .empty-cart .empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: var(--accent-light);
        color: var(--accent);
        margin-bottom: 1rem;
    }
    .empty-cart p {
        color: var(--muted);
        font-size: 0.95rem;
        margin: 0 0 1.5rem;
    }
    .empty-cart .btn-empty {
        display: inline-block;
        padding: 0.75rem 1.75rem;
        background: var(--accent);
        color: #fff;
        border-radius: var(--radius);
        font-size: 0.92rem;
        font-weight: 700;
        transition: background 0.15s;
    }
    .empty-cart .btn-empty:hover {
        background: var(--accent-dark);
        color: #fff;
        text-decoration: none;
    }

    /* ─── ریسپانسیو موبایل ─── */
    @media (max-width: 640px) {
        .cart-item { flex-wrap: wrap; }
        .item-image { width: 72px; height: 72px; }
        .item-info {
            flex-basis: calc(100% - 72px - 1rem);
        }
        .item-actions {
            width: 100%;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.75rem;
            border-top: 1px solid var(--divider);
        }
    }
</style>

<div class="cart-page">

    <h1 class="page-title">سبد خرید</h1>

    @if(count($items) > 0)

        <div class="cart-layout">

            {{-- ─── لیست آیتم‌ها ─── --}}
            <div class="cart-items">
                @foreach($items as $item)
                    <div class="cart-item"
                         id="cart-item-{{ $item['product_id'] }}"
                         data-price="{{ $item['price'] }}">

                        <div class="item-image">
                            @if(!empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}">
                            @else
                                بدون تصویر
                            @endif
                        </div>

                        <div class="item-info">
                            <a href="{{ route('products.show', $item['slug'] ?? '#') }}" class="item-title">
                                {{ $item['title'] }}
                            </a>

                            @if(!empty($item['variant']))
                                <p class="item-variant">{{ $item['variant'] }}</p>
                            @endif

                            <p class="item-unit-price">
                                {{ number_format($item['price']) }} تومان
                            </p>

                            <div class="qty-control">
                                <button type="button"
                                        class="qty-btn qty-minus"
                                        onclick="updateCart({{ $item['product_id'] }}, {{ max(1, $item['qty'] - 1) }})"
                                        {{ $item['qty'] <= 1 ? 'disabled' : '' }}
                                        aria-label="کاهش تعداد">−</button>

                                <span class="qty-value" id="qty-{{ $item['product_id'] }}">{{ $item['qty'] }}</span>

                                <button type="button"
                                        class="qty-btn qty-plus"
                                        onclick="updateCart({{ $item['product_id'] }}, {{ $item['qty'] + 1 }})"
                                        aria-label="افزایش تعداد">+</button>
                            </div>
                        </div>

                        <div class="item-actions">
                            <p class="item-total" id="item-total-{{ $item['product_id'] }}">
                                {{ number_format($item['price'] * $item['qty']) }} تومان
                            </p>
                            <button type="button"
                                    class="remove-btn"
                                    onclick="removeFromCart({{ $item['product_id'] }})">
                                حذف
                            </button>
                        </div>

                    </div>
                @endforeach
            </div>

            {{-- ─── خلاصه سفارش ─── --}}
            <div class="cart-summary">
                <div class="summary-card">
                    <h3>خلاصه سفارش</h3>

                    <div class="summary-row">
                        <span>تعداد کالاها</span>
                        <span id="cart-count">{{ array_sum(array_column($items, 'qty')) }}</span>
                    </div>

                    <div class="summary-row total">
                        <span>مبلغ قابل پرداخت</span>
                        <span id="cart-total">{{ number_format($total) }} تومان</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn-checkout">
                        ادامه جهت تسویه
                    </a>

                    <a href="{{ route('products.index') }}" class="link-continue">
                        ← ادامه خرید
                    </a>
                </div>
            </div>

        </div>

    @else

        {{-- ─── سبد خالی ─── --}}
        <div class="empty-cart">
            <div class="empty-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </div>
            <p>سبد خرید شما خالی است.</p>
            <a href="{{ route('products.index') }}" class="btn-empty">رفتن به فروشگاه</a>
        </div>

    @endif

</div>

{{-- ═══════ اسکریپت AJAX ═══════ --}}
<script>
    var CART_UPDATE_URL = '{{ url("/cart/update") }}';
    var CART_REMOVE_URL = '{{ url("/cart/remove") }}';
    var CSRF_TOKEN      = '{{ csrf_token() }}';

    async function updateCart(productId, newQty) {
        try {
            const response = await fetch(CART_UPDATE_URL + '/' + productId, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ qty: newQty })
            });

            const data = await response.json();
            if (!response.ok) return;

            const itemEl = document.getElementById('cart-item-' + productId);
            if (!itemEl) return;

            const unitPrice = parseInt(itemEl.dataset.price, 10) || 0;

            // تعداد
            document.getElementById('qty-' + productId).textContent = newQty;

            // مجموع آیتم
            document.getElementById('item-total-' + productId).textContent =
                new Intl.NumberFormat('en-US').format(unitPrice * newQty) + ' تومان';

            // مجموع کل
            document.getElementById('cart-total').textContent =
                new Intl.NumberFormat('en-US').format(data.cart_total) + ' تومان';
            document.getElementById('cart-count').textContent = data.cart_count;

            // دکمه منها
            const minusBtn = itemEl.querySelector('.qty-minus');
            if (minusBtn) minusBtn.disabled = (newQty <= 1);

        } catch (error) {
            console.error('خطا در به‌روزرسانی سبد خرید:', error);
        }
    }

    async function removeFromCart(productId) {
        if (!confirm('آیا از حذف این محصول اطمینان دارید؟')) return;

        try {
            const response = await fetch(CART_REMOVE_URL + '/' + productId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (!response.ok) return;

            // حذف از DOM
            const itemEl = document.getElementById('cart-item-' + productId);
            if (itemEl) itemEl.remove();

            // خلاصه
            document.getElementById('cart-total').textContent =
                new Intl.NumberFormat('en-US').format(data.cart_total) + ' تومان';
            document.getElementById('cart-count').textContent = data.cart_count;

            // اگر سبد خالی شد، رفرش برای نمایش حالت خالی
            if (data.cart_count === 0) window.location.reload();

        } catch (error) {
            console.error('خطا در حذف از سبد خرید:', error);
        }
    }
</script>

@endsection
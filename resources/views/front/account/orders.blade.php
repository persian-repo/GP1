@extends('layouts.front')

@section('title', 'سفارش‌های من | ' . config('app.name'))

@section('content')

<style>
    .account-page { padding: 1.75rem 0 1rem; }
    .page-head { margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--divider); }
    .page-head h1 {
        font-size: 1.25rem; color: var(--ink);
        margin: 0; padding-right: 0.9rem; position: relative; font-weight: 700;
    }
    .page-head h1::before {
        content: ""; position: absolute; right: 0; top: 0.35em; bottom: 0.35em;
        width: 3px; background: var(--accent); border-radius: 2px;
    }
    .orders-list { display: flex; flex-direction: column; gap: 0.6rem; }
    .order-item {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 1rem 1.15rem;
        display: block; color: inherit;
        transition: background 0.15s;
    }
    .order-item:hover { background: #fefdfb; text-decoration: none; }
    .order-item:hover .code { color: var(--accent); }
    .order-item-head {
        display: flex; justify-content: space-between; gap: 1rem;
        margin-bottom: 0.3rem;
    }
    .code { font-family: monospace; font-weight: 700; direction: ltr; color: var(--ink); }
    .status { font-size: 0.75rem; padding: 0.15rem 0.55rem; border-radius: 4px; background: var(--paper); }
    .meta { display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.78rem; color: var(--muted); }
    .empty-state {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 3rem 1.5rem; text-align: center;
        color: var(--muted); font-size: 0.92rem;
    }
    .empty-state a {
        display: inline-block; margin-top: 1rem;
        padding: 0.55rem 1.25rem;
        background: var(--accent); color: #fff;
        border-radius: var(--radius); font-weight: 700; font-size: 0.85rem;
        text-decoration: none;
    }
    .pagination-wrap {
        display: flex; justify-content: center;
        margin-top: 2rem; padding-top: 1.5rem;
        border-top: 1px solid var(--divider);
    }
    .pagination { display: flex; flex-wrap: wrap; gap: 0.4rem; justify-content: center; }
    .page-btn {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 36px; height: 36px; padding: 0 0.7rem;
        background: var(--surface); color: var(--ink);
        border-radius: var(--radius); font-size: 0.84rem;
        text-decoration: none;
    }
    .page-btn:hover { background: var(--accent-light); color: var(--accent-dark); text-decoration: none; }
    .page-btn.current { background: var(--accent); color: #fff; font-weight: 700; }
    .page-btn.disabled { color: var(--muted); opacity: 0.5; pointer-events: none; }
</style>

<div class="account-page">

    <div class="page-head">
        <h1>سفارش‌های من</h1>
    </div>

    @if($orders->count())
        <div class="orders-list">
            @foreach($orders as $order)
                <a href="{{ route('order.success', $order->tracking_code) }}" class="order-item">
                    <div class="order-item-head">
                        <span class="code">{{ $order->tracking_code }}</span>
                        <span class="status">{{ $order->status }}</span>
                    </div>
                    <div class="meta">
                        <span>تاریخ: {{ $order->created_at->format('Y/m/d') }}</span>
                        <span>مبلغ: {{ number_format($order->total_amount) }} تومان</span>
                        <span>پرداخت: {{ $order->payment_status }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        @if($orders->hasPages())
            <div class="pagination-wrap">
                <nav class="pagination">
                    @if($orders->onFirstPage())
                        <span class="page-btn disabled">قبلی</span>
                    @else
                        <a href="{{ $orders->previousPageUrl() }}" class="page-btn">قبلی</a>
                    @endif
                    @foreach($orders->getUrlRange(max(1, $orders->currentPage() - 2), min($orders->lastPage(), $orders->currentPage() + 2)) as $page => $url)
                        @if($page == $orders->currentPage())
                            <span class="page-btn current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($orders->hasMorePages())
                        <a href="{{ $orders->nextPageUrl() }}" class="page-btn">بعدی</a>
                    @else
                        <span class="page-btn disabled">بعدی</span>
                    @endif
                </nav>
            </div>
        @endif
    @else
        <div class="empty-state">
            هنوز سفارشی ثبت نکرده‌اید.
            <br>
            <a href="{{ route('products.index') }}">رفتن به فروشگاه</a>
        </div>
    @endif

</div>

@endsection
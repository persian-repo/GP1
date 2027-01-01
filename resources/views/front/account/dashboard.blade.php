@extends('layouts.front')

@section('title', 'حساب کاربری | ' . config('app.name'))

@section('content')

<style>
    .account-page { padding: 1.75rem 0 1rem; }
    .page-head {
        display: flex; align-items: baseline; justify-content: space-between;
        gap: 1rem; flex-wrap: wrap;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--divider);
    }
    .page-head h1 {
        font-size: 1.25rem; color: var(--ink);
        margin: 0; padding-right: 0.9rem;
        position: relative; font-weight: 700;
    }
    .page-head h1::before {
        content: ""; position: absolute; right: 0; top: 0.35em; bottom: 0.35em;
        width: 3px; background: var(--accent); border-radius: 2px;
    }

    /* ─── Stats ─── */
    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .stat {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
    }
    .stat .label {
        font-size: 0.82rem; color: var(--muted);
        margin-bottom: 0.35rem;
    }
    .stat .value {
        font-size: 1.35rem; font-weight: 700;
        color: var(--accent);
        line-height: 1.3;
    }
    .stat .value small { font-size: 0.75rem; color: var(--muted); font-weight: 500; margin-right: 0.25rem; }

    /* ─── کارت‌ها ─── */
    .panel {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .panel h3 {
        font-size: 1rem; color: var(--ink);
        margin: 0 0 1.25rem;
        padding-right: 0.85rem; position: relative;
    }
    .panel h3::before {
        content: ""; position: absolute; right: 0; top: 0.35em; bottom: 0.35em;
        width: 3px; background: var(--accent); border-radius: 2px;
    }

    /* ─── سفارش‌ها ─── */
    .order-row {
        display: flex; align-items: center; gap: 0.75rem;
        padding: 0.75rem 0; border-bottom: 1px solid var(--divider);
        font-size: 0.88rem;
    }
    .order-row:last-child { border-bottom: 0; }
    .order-row .code { font-family: monospace; direction: ltr; color: var(--muted); font-size: 0.82rem; }
    .order-row .amount { margin-right: auto; font-weight: 700; color: var(--accent); }
    .order-row .status {
        font-size: 0.72rem; padding: 0.15rem 0.5rem;
        border-radius: 4px; background: var(--paper); color: var(--muted);
    }

    /* ─── Quick links ─── */
    .quick-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.75rem;
    }
    .quick-link {
        display: block; padding: 1rem;
        background: var(--paper); border-radius: var(--radius);
        text-align: center;
        color: var(--ink); font-size: 0.88rem; font-weight: 700;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
    }
    .quick-link:hover { background: var(--accent-light); color: var(--accent-dark); text-decoration: none; }

    .empty-tip {
        color: var(--muted); font-size: 0.88rem;
        text-align: center; padding: 1.5rem 0;
    }
</style>

<div class="account-page">

    <div class="page-head">
        <h1>حساب کاربری</h1>
        <a href="{{ route('account.profile') }}" style="color: var(--accent); font-size: 0.85rem; font-weight: 700;">
            ویرایش پروفایل ←
        </a>
    </div>

    {{-- خلاصه وضعیت --}}
    <div class="stats">
        <div class="stat">
            <div class="label">تعداد سفارش‌ها</div>
            <div class="value">{{ number_format($totalOrders) }}</div>
        </div>
        <div class="stat">
            <div class="label">مجموع خرید</div>
            <div class="value">{{ number_format($totalSpent) }}<small>تومان</small></div>
        </div>
        <div class="stat">
            <div class="label">تیکت‌های باز</div>
            <div class="value">{{ number_format($openTickets) }}</div>
        </div>
    </div>

    {{-- آخرین سفارش‌ها --}}
    <div class="panel">
        <h3>آخرین سفارش‌ها</h3>

        @if($recentOrders->isNotEmpty())
            @foreach($recentOrders as $order)
                <div class="order-row">
                    <span class="code">{{ $order->tracking_code }}</span>
                    <span class="status">{{ $order->status }}</span>
                    <span class="amount">{{ number_format($order->total_amount) }} ت</span>
                </div>
            @endforeach
        @else
            <p class="empty-tip">هنوز سفارشی ثبت نکرده‌اید.</p>
        @endif
    </div>

    {{-- لینک‌های سریع --}}
    <div class="panel">
        <h3>دسترسی سریع</h3>
        <div class="quick-links">
            <a href="{{ route('account.orders') }}" class="quick-link">سفارش‌ها</a>
            <a href="{{ route('tickets.index') }}" class="quick-link">تیکت‌ها</a>
            <a href="{{ route('orders.track') }}" class="quick-link">پیگیری سفارش</a>
            <a href="{{ route('cart.index') }}" class="quick-link">سبد خرید</a>
            <a href="{{ route('account.profile') }}" class="quick-link">ویرایش پروفایل</a>
        </div>
    </div>

</div>

@endsection
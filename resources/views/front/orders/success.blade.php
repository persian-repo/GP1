@extends('layouts.front')

@php
    $statusKey = $order->status ?? 'pending';

    $statusMeta = match ($statusKey) {
        'pending' => [
            'icon'       => '⏱',
            'iconClass'  => 'status-pending',
            'title'      => 'سفارش شما ثبت شد',
            'subtitle'   => 'در انتظار تأیید و آماده‌سازی توسط فروشگاه',
            'trackLabel' => 'کد رهگیری سفارش:',
            'pageTitle'  => 'سفارش ثبت شد',
        ],
        'processing' => [
            'icon'       => '⚙',
            'iconClass'  => 'status-processing',
            'title'      => 'سفارش در حال آماده‌سازی است',
            'subtitle'   => 'تیم ما در حال بسته‌بندی سفارش شما است',
            'trackLabel' => 'کد رهگیری سفارش:',
            'pageTitle'  => 'در حال آماده‌سازی',
        ],
        'shipped' => [
            'icon'       => '🚚',
            'iconClass'  => 'status-shipped',
            'title'      => 'سفارش شما ارسال شد',
            'subtitle'   => 'مرسوله در مسیر تحویل به شما است',
            'trackLabel' => 'کد رهگیری مرسوله:',
            'pageTitle'  => 'سفارش ارسال شد',
        ],
        'completed' => [
            'icon'       => '✓',
            'iconClass'  => 'status-completed',
            'title'      => 'سفارش تحویل داده شد',
            'subtitle'   => 'از خرید شما سپاسگزاریم. منتظر بازگشت شما هستیم.',
            'trackLabel' => 'کد سفارش:',
            'pageTitle'  => 'سفارش تحویل داده شد',
        ],
        'cancelled' => [
            'icon'       => '✕',
            'iconClass'  => 'status-cancelled',
            'title'      => 'این سفارش لغو شده است',
            'subtitle'   => 'در صورت کسر مبلغ، بازگشت وجه تا ۷۲ ساعت انجام می‌شود.',
            'trackLabel' => 'کد سفارش:',
            'pageTitle'  => 'سفارش لغو شد',
        ],
        default => [
            'icon'       => '✓',
            'iconClass'  => 'status-completed',
            'title'      => 'جزئیات سفارش',
            'subtitle'   => '',
            'trackLabel' => 'کد سفارش:',
            'pageTitle'  => 'جزئیات سفارش',
        ],
    };

    $paymentMeta = match ($order->payment_status ?? 'unpaid') {
        'paid' => [
            'label' => 'پرداخت شده',
            'class' => 'payment-paid',
        ],
        'pending' => [
            'label' => 'در انتظار پرداخت',
            'class' => 'payment-pending',
        ],
        'failed' => [
            'label' => 'پرداخت ناموفق',
            'class' => 'payment-failed',
        ],
        default => [
            'label' => 'پرداخت نشده',
            'class' => 'payment-unpaid',
        ],
    };
@endphp

@section('title', $statusMeta['pageTitle'] . ' | ' . config('app.name', 'GP Store'))

@section('content')

<style>
    .success-page { max-width: 860px; margin: 0 auto; padding: 2rem 0 1rem; }

    /* ─── سر صفحه ─── */
    .success-head {
        text-align: center;
        margin-bottom: 2rem;
    }
    .success-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--accent-light);
        color: var(--accent);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    /* رنگ آیکن بر اساس وضعیت */
    .success-icon.status-pending    { background: #fef3c7; color: #92400e; }
    .success-icon.status-processing { background: #dbeafe; color: #1e40af; }
    .success-icon.status-shipped    { background: #ede9fe; color: #5b21b6; }
    .success-icon.status-completed  { background: var(--accent-light); color: var(--accent); }
    .success-icon.status-cancelled  { background: #fee2e2; color: #991b1b; }

    .success-head h1 {
        font-size: 1.4rem;
        color: var(--ink);
        margin: 0 0 0.5rem;
        font-weight: 700;
    }
    .success-head p {
        color: var(--muted);
        font-size: 0.92rem;
        margin: 0;
    }
    .success-head .tracking-code {
        display: inline-block;
        margin-top: 0.5rem;
        padding: 0.35rem 0.85rem;
        background: var(--surface);
        border-radius: var(--radius);
        font-size: 1rem;
        font-weight: 700;
        color: var(--accent);
        letter-spacing: 0.05em;
        direction: ltr;
    }

    /* ─── بج پرداخت ─── */
    .payment-badge {
        display: inline-block;
        margin-top: 0.7rem;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .payment-badge.payment-paid    { background: var(--accent-light); color: var(--accent-dark); }
    .payment-badge.payment-pending { background: #fef3c7; color: #92400e; }
    .payment-badge.payment-failed  { background: #fee2e2; color: #991b1b; }
    .payment-badge.payment-unpaid  { background: #e5e7eb; color: #4b5563; }

    /* ─── کارت‌ها ─── */
    .panel {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .panel h3 {
        font-size: 1rem;
        color: var(--ink);
        margin: 0 0 1.25rem;
        padding-right: 0.85rem;
        position: relative;
    }
    .panel h3::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.35em;
        bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }

    /* ─── تایم‌لاین ─── */
    .timeline {
        display: flex;
        align-items: flex-start;
        gap: 0;
    }
    .timeline-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        min-width: 0;
        text-align: center;
    }
    .timeline-dot {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 700;
        background: var(--paper);
        color: var(--muted);
    }
    .timeline-step.done .timeline-dot {
        background: var(--accent);
        color: #fff;
    }
    .timeline-step p {
        font-size: 0.75rem;
        color: var(--muted);
        margin: 0.5rem 0 0;
        line-height: 1.5;
    }
    .timeline-step.done p { color: var(--ink); font-weight: 500; }

    .timeline-bar {
        flex: 1;
        height: 2px;
        background: var(--divider);
        margin-top: 16px;
    }
    .timeline-bar.done { background: var(--accent); }

    /* ─── دو ستون ─── */
    .two-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .two-col .panel { margin-bottom: 0; }
    @media (max-width: 700px) {
        .two-col { grid-template-columns: 1fr; }
    }

    /* ─── جزئیات مالی ─── */
    .amounts { display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.9rem; }
    .amount-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
    }
    .amount-row .label { color: var(--muted); }
    .amount-row .value { color: var(--ink); font-weight: 500; }
    .amount-row.discount .value { color: var(--accent); }
    .amount-row.total {
        padding-top: 0.75rem;
        border-top: 1px solid var(--divider);
        margin-top: 0.4rem;
        font-size: 1rem;
        font-weight: 700;
    }
    .amount-row.total .value { color: var(--accent); }
    .amount-row.meta {
        font-size: 0.78rem;
        color: var(--muted);
        padding-top: 0.4rem;
    }
    .amount-row.meta .value { color: var(--muted); font-weight: 400; }

    /* ─── آدرس ─── */
    .address-info {
        font-size: 0.88rem;
        line-height: 1.85;
        color: #3f3f3f;
    }
    .address-info .name {
        color: var(--ink);
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .address-info .phone {
        margin-top: 0.6rem;
        color: var(--muted);
        font-size: 0.82rem;
    }

    /* ─── اقلام سفارش ─── */
    .items-list { display: flex; flex-direction: column; }
    .item-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.85rem 0;
        border-bottom: 1px solid var(--divider);
    }
    .item-row:last-child { border-bottom: 0; padding-bottom: 0; }
    .item-row:first-child { padding-top: 0; }

    .item-image {
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        border-radius: var(--radius);
        background: var(--paper);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c7c7c2;
        font-size: 0.7rem;
    }
    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-info {
        flex: 1;
        min-width: 0;
    }
    .item-info .title {
        font-size: 0.9rem;
        color: var(--ink);
        font-weight: 500;
        margin: 0 0 0.25rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .item-info .sub {
        font-size: 0.78rem;
        color: var(--muted);
    }

    .item-total {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--accent);
        white-space: nowrap;
    }

    /* ─── دکمه‌ها ─── */
    .actions {
        display: flex;
        justify-content: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 2rem;
    }
    .btn {
        padding: 0.75rem 1.75rem;
        border-radius: var(--radius);
        font-size: 0.9rem;
        font-weight: 700;
        transition: background 0.15s, color 0.15s;
        text-align: center;
    }
    .btn:hover { text-decoration: none; }
    .btn-primary {
        background: var(--accent);
        color: #fff;
    }
    .btn-primary:hover { background: var(--accent-dark); color: #fff; }
    .btn-plain {
        background: var(--surface);
        color: var(--ink);
    }
    .btn-plain:hover { background: var(--accent-light); color: var(--accent-dark); }

    @media (max-width: 640px) {
        .success-head h1 { font-size: 1.15rem; }
        .timeline-step p { font-size: 0.68rem; }
        .timeline-dot { width: 28px; height: 28px; font-size: 0.72rem; }
        .timeline-bar { margin-top: 13px; }
        .panel { padding: 1.15rem; }
        .actions { flex-direction: column; }
        .btn { width: 100%; }
    }
</style>

<div class="success-page">

    {{-- ─── سر صفحه (پویا بر اساس وضعیت) ─── --}}
    <div class="success-head">
        <div class="success-icon {{ $statusMeta['iconClass'] }}">{{ $statusMeta['icon'] }}</div>

        <h1>{{ $statusMeta['title'] }}</h1>

        @if(!empty($statusMeta['subtitle']))
            <p>{{ $statusMeta['subtitle'] }}</p>
        @endif

        <p style="margin-top: 0.6rem;">{{ $statusMeta['trackLabel'] }}</p>
        <span class="tracking-code">{{ $order->tracking_code }}</span>

        <div>
            <span class="payment-badge {{ $paymentMeta['class'] }}">{{ $paymentMeta['label'] }}</span>
        </div>
    </div>

    {{-- ─── تایم‌لاین وضعیت ─── --}}
    <div class="panel">
        <h3>وضعیت سفارش</h3>
        <div class="timeline">
            @foreach($timeline as $step)
                <div class="timeline-step {{ $step['done'] ? 'done' : '' }}">
                    <div class="timeline-dot">
                        @if($step['done'])
                            ✓
                        @else
                            {{ $loop->index + 1 }}
                        @endif
                    </div>
                    <p>{{ $step['title'] }}</p>
                </div>
                @if(!$loop->last)
                    <div class="timeline-bar {{ $timeline[$loop->index + 1]['done'] ? 'done' : '' }}"></div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- ─── دو ستون: مالی و آدرس ─── --}}
    <div class="two-col">

        {{-- جزئیات مالی --}}
        <div class="panel">
            <h3>جزئیات مالی</h3>
            <div class="amounts">
                <div class="amount-row">
                    <span class="label">مجموع اقلام</span>
                    <span class="value">{{ number_format($summary['subtotal'] ?? 0) }} تومان</span>
                </div>
                @if(!empty($summary['discount']) && $summary['discount'] > 0)
                    <div class="amount-row discount">
                        <span class="label">تخفیف</span>
                        <span class="value">− {{ number_format($summary['discount']) }} تومان</span>
                    </div>
                @endif
                <div class="amount-row">
                    <span class="label">هزینه ارسال</span>
                    <span class="value">{{ number_format($summary['shipping_cost'] ?? 0) }} تومان</span>
                </div>
                <div class="amount-row total">
                    <span>مبلغ کل</span>
                    <span class="value">{{ number_format($summary['total'] ?? 0) }} تومان</span>
                </div>
                <div class="amount-row meta">
                    <span class="label">وضعیت پرداخت</span>
                    <span class="value">
                        {{ $paymentMeta['label'] }}
                        @if($order->payment_status === 'paid' && !empty($order->payment_method))
                            — {{ $order->payment_method }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        {{-- آدرس ارسال --}}
        <div class="panel">
            <h3>آدرس ارسال</h3>
            <div class="address-info">
                <p class="name">{{ $shipping['name'] ?? '—' }}</p>
                <p>{{ $shipping['address1'] ?? '' }}</p>
                @if(!empty($shipping['address2']))
                    <p>{{ $shipping['address2'] }}</p>
                @endif
                <p>
                    {{ $shipping['city'] ?? '' }}@if(!empty($shipping['state'])), {{ $shipping['state'] }}@endif
                    @if(!empty($shipping['postal'])) — {{ $shipping['postal'] }}@endif
                </p>
                @if(!empty($shipping['country']))
                    <p>{{ $shipping['country'] }}</p>
                @endif
                @if(!empty($shipping['phone']))
                    <p class="phone" dir="ltr">📞 {{ $shipping['phone'] }}</p>
                @endif
            </div>
        </div>

    </div>

    {{-- ─── اقلام سفارش ─── --}}
    <div class="panel">
        <h3>اقلام سفارش ({{ count($items) }})</h3>
        <div class="items-list">
            @foreach($items as $item)
                <div class="item-row">
                    <div class="item-image">
                        @if(!empty($item['image']))
                            <img src="{{ asset('storage/products/' . $item['image']) }}"
                                 alt="{{ $item['title'] ?? '' }}">
                        @else
                            —
                        @endif
                    </div>

                    <div class="item-info">
                        <p class="title">{{ $item['title'] ?? 'محصول حذف شده' }}</p>
                        <span class="sub">
                            {{ number_format($item['price'] ?? 0) }} تومان × {{ $item['quantity'] }}
                        </span>
                    </div>

                    <div class="item-total">
                        {{ number_format($item['total'] ?? 0) }} تومان
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ─── دکمه‌ها ─── --}}
    <div class="actions">
        @if($order->status !== 'cancelled')
            <a href="{{ $trackUrl }}" class="btn btn-primary">پیگیری سفارش</a>
            <a href="{{ route('home') }}" class="btn btn-plain">بازگشت به فروشگاه</a>
        @else
            <a href="{{ route('home') }}" class="btn btn-primary">بازگشت به فروشگاه</a>
        @endif
    </div>

</div>

@endsection
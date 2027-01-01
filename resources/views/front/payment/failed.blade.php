@extends('layouts.front')

@section('title', 'پرداخت ناموفق | ' . config('app.name'))

@section('content')

<style>
    .pf-page { max-width: 560px; margin: 0 auto; padding: 2.5rem 0 1rem; }

    .pf-card {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 2rem 1.75rem;
        text-align: center;
    }

    /* آیکن قرمز */
    .pf-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #fee2e2;
        color: #991b1b;
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .pf-title {
        font-size: 1.2rem;
        color: var(--ink);
        margin: 0 0 0.5rem;
        font-weight: 700;
    }

    .pf-subtitle {
        color: var(--muted);
        font-size: 0.88rem;
        line-height: 1.85;
        margin: 0 0 1.5rem;
    }

    /* دلیل */
    .pf-reason {
        background: #fef2f2;
        border-radius: var(--radius);
        padding: 0.85rem 1rem;
        font-size: 0.86rem;
        color: #7f1d1d;
        line-height: 1.8;
        margin-bottom: 1.35rem;
        text-align: right;
    }
    .pf-reason .label {
        display: block;
        font-size: 0.72rem;
        color: #b91c1c;
        font-weight: 700;
        margin-bottom: 0.3rem;
    }

    /* اطلاعات سفارش */
    .pf-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.85rem;
        padding: 1rem;
        background: var(--paper);
        border-radius: var(--radius);
        margin-bottom: 1.5rem;
        text-align: right;
        font-size: 0.85rem;
    }
    .pf-info .label {
        color: var(--muted);
        font-size: 0.72rem;
        display: block;
        margin-bottom: 0.2rem;
    }
    .pf-info .value {
        color: var(--ink);
        font-weight: 700;
    }
    .pf-info .value.mono {
        font-family: monospace;
        direction: ltr;
        letter-spacing: 0.02em;
        font-size: 0.82rem;
    }
    @media (max-width: 480px) {
        .pf-info { grid-template-columns: 1fr; }
    }

    /* دکمه‌ها */
    .pf-actions {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        margin-bottom: 1.35rem;
    }
    .pf-btn {
        display: block;
        padding: 0.8rem 1rem;
        border-radius: var(--radius);
        font-size: 0.9rem;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
    }
    .pf-btn-primary {
        background: var(--accent);
        color: #fff;
    }
    .pf-btn-primary:hover {
        background: var(--accent-dark);
        color: #fff;
        text-decoration: none;
    }
    .pf-btn-plain {
        background: var(--paper);
        color: var(--ink);
    }
    .pf-btn-plain:hover {
        background: #ececea;
        color: var(--ink);
        text-decoration: none;
    }

    /* راهنما */
    .pf-help {
        padding-top: 1.25rem;
        border-top: 1px solid var(--divider);
        font-size: 0.78rem;
        color: var(--muted);
        line-height: 1.95;
        text-align: right;
    }
    .pf-help a {
        color: var(--accent);
        font-weight: 700;
    }
    .pf-help a:hover { color: var(--accent-dark); }
</style>

<div class="pf-page">
    <div class="pf-card">

        <div class="pf-icon">✕</div>

        <h1 class="pf-title">پرداخت ناموفق بود</h1>
        <p class="pf-subtitle">
            @if($canRetry)
                سفارش شما در سیستم ثبت شده است. در صورت تمایل می‌توانید مجدداً پرداخت کنید.
            @else
                این سفارش قابل پرداخت نیست. در صورت نیاز با پشتیبانی تماس بگیرید.
            @endif
        </p>

        {{-- دلیل --}}
        <div class="pf-reason">
            <span class="label">دلیل</span>
            {{ $reason }}
        </div>

        {{-- اطلاعات سفارش --}}
        <div class="pf-info">
            <div>
                <span class="label">کد رهگیری سفارش</span>
                <span class="value mono">{{ $order->tracking_code }}</span>
            </div>
            <div>
                <span class="label">مبلغ قابل پرداخت</span>
                <span class="value">{{ number_format($order->total_amount) }} تومان</span>
            </div>
        </div>

        {{-- دکمه‌ها --}}
        <div class="pf-actions">
            @if($canRetry)
                <a href="{{ route('payment.pay', $order->tracking_code) }}" class="pf-btn pf-btn-primary">
                    تلاش دوباره برای پرداخت
                </a>
            @endif

            <a href="{{ route('order.success', $order->tracking_code) }}" class="pf-btn pf-btn-plain">
                مشاهده سفارش
            </a>

            <a href="{{ route('home') }}" class="pf-btn pf-btn-plain">
                بازگشت به فروشگاه
            </a>
        </div>

        {{-- راهنما --}}
        <p class="pf-help">
            اگر مبلغی از حساب شما کسر شده باشد، طی ۷۲ ساعت آینده به‌صورت خودکار بازگردانده می‌شود.
            <br>
            در صورت نیاز به کمک، با <a href="{{ route('tickets.create') }}">پشتیبانی</a> در تماس باشید.
        </p>

    </div>
</div>

@endsection
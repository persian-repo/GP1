@extends('layouts.front')

@section('title', 'تسویه حساب | ' . config('app.name', 'GP Store'))

@php
    // Guard: اگر کنترلر $lastOrder را نفرستد، مشکلی پیش نیاید
    $lastOrder = $lastOrder ?? null;

    // Priority: old() > آخرین سفارش > کاربر لاگین
    $defaultRecipient = old('recipient_name', $lastOrder?->shipping_recipient_name ?? auth()->user()?->name ?? '');
    $defaultPhone     = old('phone',          $lastOrder?->shipping_phone          ?? auth()->user()?->phone ?? '');
    $defaultPostal    = old('postal_code',    $lastOrder?->shipping_postal_code    ?? '');
    $defaultAddress1  = old('address_line1',  $lastOrder?->shipping_address_line1  ?? '');
    $defaultAddress2  = old('address_line2',  $lastOrder?->shipping_address_line2  ?? '');
    $defaultLat       = old('latitude',       $lastOrder?->shipping_latitude       ?? '');
    $defaultLng       = old('longitude',      $lastOrder?->shipping_longitude      ?? '');

    $prefilledFromProfile = auth()->check()
        && ($lastOrder !== null || auth()->user()?->name || auth()->user()?->phone);
@endphp

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    .checkout-page { padding: 2rem 0 1rem; max-width: 1050px; margin: 0 auto; }

    .page-title {
        font-size: 1.3rem; color: var(--ink); margin: 0 0 1.5rem;
        padding-right: 0.9rem; position: relative; font-weight: 700;
    }
    .page-title::before {
        content: ""; position: absolute; right: 0; top: 0.35em; bottom: 0.35em;
        width: 3px; background: var(--accent); border-radius: 2px;
    }

    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        grid-template-areas:
            "wizard summary"
            "form   summary";
        gap: 1.5rem;
        align-items: start;
    }
    @media (max-width: 900px) {
        .checkout-layout {
            grid-template-columns: 1fr;
            grid-template-areas:
                "wizard"
                "summary"
                "form";
        }
    }

    /* ─── نوار مراحل ─── */
    .wizard-steps {
        grid-area: wizard;
        position: sticky;
        top: 58px;
        z-index: 30;
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        gap: 0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
    }

    .wizard-step {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex: 1;
        min-width: 0;
        padding: 0 0.4rem;
        color: var(--muted);
        font-size: 0.82rem;
        font-weight: 500;
    }

    .wizard-step .step-num {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: var(--paper);
        color: var(--muted);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
        flex-shrink: 0;
        transition: background 0.2s, color 0.2s;
    }

    .wizard-step .step-title {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .wizard-step .step-title .short { display: none; }
    .wizard-step .step-title .full  { display: inline; }

    .wizard-step.active .step-num { background: var(--accent); color: #fff; }
    .wizard-step.active           { color: var(--ink); font-weight: 700; }
    .wizard-step.done  .step-num  { background: var(--accent-light); color: var(--accent); }
    .wizard-step.done             { color: var(--accent); }

    .wizard-bar {
        flex: 1;
        height: 2px;
        background: var(--divider);
        align-self: center;
        min-width: 12px;
    }
    .wizard-bar.done { background: var(--accent); }

    /* ─── پنل فرم ─── */
    .form-col { grid-area: form; }
    .wizard-panel {
        background: var(--surface); border-radius: var(--radius-lg);
        padding: 1.5rem; display: none;
    }
    .wizard-panel.active { display: block; }
    .wizard-panel h2 {
        font-size: 1rem; color: var(--ink); margin: 0 0 1.25rem;
        padding-bottom: 0.7rem; border-bottom: 1px solid var(--divider);
    }

    /* ─── بنر پیش‌پر شده ─── */
    .prefilled-notice {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        padding: 0.7rem 0.85rem;
        background: var(--accent-light);
        border-radius: var(--radius);
        font-size: 0.82rem;
        color: var(--accent-dark);
        margin-bottom: 1.15rem;
        line-height: 1.7;
    }
    .prefilled-notice .icon {
        flex-shrink: 0;
        font-weight: 700;
        font-size: 0.95rem;
        line-height: 1.4;
    }
    .prefilled-notice .text { flex: 1; }
    .prefilled-notice .dismiss {
        background: none;
        border: 0;
        color: var(--accent-dark);
        opacity: 0.7;
        font-size: 1rem;
        line-height: 1;
        cursor: pointer;
        padding: 0 0.2rem;
        flex-shrink: 0;
        transition: opacity 0.15s;
    }
    .prefilled-notice .dismiss:hover { opacity: 1; }

    /* ─── فیلدها ─── */
    .form-group { margin-bottom: 1.1rem; }
    .form-group:last-of-type { margin-bottom: 0; }
    .form-group label {
        display: block; font-size: 0.84rem; font-weight: 700;
        color: var(--ink); margin-bottom: 0.4rem;
    }
    .form-group input,
    .form-group textarea {
        width: 100%; padding: 0.65rem 0.9rem;
        background: var(--paper); border: 0; border-radius: var(--radius);
        font-size: 0.88rem; color: var(--ink); font-family: inherit;
    }
    .form-group textarea { resize: vertical; min-height: 65px; }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: 2px solid var(--accent); outline-offset: 1px;
    }
    .form-error {
        display: block; margin-top: 0.3rem;
        font-size: 0.78rem; color: #b91c1c;
    }

    .form-row {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 1rem; margin-bottom: 1.1rem;
    }
    .form-row .form-group { margin-bottom: 0; }
    @media (max-width: 600px) {
        .form-row { grid-template-columns: 1fr; gap: 0; }
        .form-row .form-group { margin-bottom: 1.1rem; }
        .form-row .form-group:last-child { margin-bottom: 0; }
    }

    /* ─── دکمه‌ها ─── */
    .wizard-nav {
        display: flex; justify-content: space-between;
        gap: 0.75rem; margin-top: 1.5rem;
        padding-top: 1rem; border-top: 1px solid var(--divider);
    }
    .btn-primary {
        padding: 0.75rem 1.5rem; background: var(--accent);
        color: #fff; border: 0; border-radius: var(--radius);
        font-size: 0.9rem; font-weight: 700; cursor: pointer;
        transition: background 0.15s;
    }
    .btn-primary:hover { background: var(--accent-dark); }
    .btn-primary:disabled { opacity: 0.6; cursor: wait; }
    .btn-outline {
        padding: 0.75rem 1.5rem; background: transparent;
        color: var(--accent); border: 2px solid var(--accent);
        border-radius: var(--radius); font-size: 0.9rem; font-weight: 700;
        cursor: pointer; transition: background 0.15s, color 0.15s;
    }
    .btn-outline:hover { background: var(--accent-light); }

    /* ─── نقشه ─── */
    .map-hint {
        font-size: 0.82rem;
        color: var(--muted);
        margin: 0 0 0.6rem;
        line-height: 1.7;
    }
    .map-wrap {
        position: relative;
        margin-bottom: 1rem;
        border-radius: var(--radius);
        overflow: hidden;
        height: 280px;
        background: var(--paper);
        isolation: isolate;
    }
    #checkout-map { width: 100%; height: 100%; direction: ltr; }

    @media (max-width: 900px) {
        .map-wrap {
            height: 50vh;
            min-height: 320px;
        }
    }

    /* ─── خلاصه سفارش ─── */
    .summary {
        grid-area: summary;
        position: sticky;
        top: 130px;
    }
    @media (max-width: 900px) {
        .summary { position: static; }
    }

    .summary-head {
        display: none;
        padding: 0.9rem 1.15rem;
        background: var(--surface);
        border-radius: var(--radius-lg);
        cursor: pointer;
        list-style: none;
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--ink);
        justify-content: space-between;
        align-items: center;
    }
    .summary-head::-webkit-details-marker { display: none; }
    .summary-head::after {
        content: "▾";
        color: var(--accent);
        font-size: 0.85rem;
    }
    .summary[open] .summary-head::after { content: "▴"; }
    .summary-total { color: var(--accent); }

    @media (max-width: 900px) {
        .summary-head { display: flex; }
        .summary[open] .summary-head {
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
        }
    }

    .summary-card {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.35rem;
    }
    @media (max-width: 900px) {
        .summary-card {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
            border-top: 1px solid var(--divider);
        }
        .summary-card h3 { display: none; }
    }

    .summary-card h3 {
        font-size: 0.95rem; color: var(--ink); margin: 0 0 1rem;
        padding-bottom: 0.7rem; border-bottom: 1px solid var(--divider);
    }

    .summary-items { max-height: 240px; overflow-y: auto; margin-bottom: 1rem; }
    .summary-item {
        display: flex; align-items: center; gap: 0.6rem;
        padding: 0.5rem 0; font-size: 0.82rem;
    }
    .summary-item + .summary-item { border-top: 1px solid var(--divider); }
    .summary-item-img {
        width: 40px; height: 40px; flex-shrink: 0;
        border-radius: var(--radius); background: var(--paper);
        overflow: hidden; display: flex; align-items: center;
        justify-content: center; color: #c7c7c2; font-size: 0.65rem;
    }
    .summary-item-img img { width: 100%; height: 100%; object-fit: cover; }
    .summary-item-info { flex: 1; min-width: 0; }
    .summary-item-info .title {
        margin: 0; color: var(--ink); font-weight: 500;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .summary-item-info .sub { color: var(--muted); font-size: 0.74rem; }
    .summary-item-total { color: var(--accent); font-weight: 700; white-space: nowrap; }

    .summary-amounts {
        display: flex; flex-direction: column; gap: 0.5rem;
        font-size: 0.85rem; padding-top: 0.75rem;
        border-top: 1px solid var(--divider);
    }
    .summary-amounts .row {
        display: flex; justify-content: space-between; color: var(--muted);
        align-items: baseline;
    }
    .summary-amounts .row.discount span:last-child { color: var(--accent); }
    .summary-amounts .row.total {
        padding-top: 0.7rem; border-top: 1px solid var(--divider);
        margin-top: 0.3rem; color: var(--ink); font-weight: 700; font-size: 1rem;
    }
    .summary-amounts .row.total span:last-child { color: var(--accent); }

    /* ─── حالت‌های هزینه ارسال ─── */
    .shipping-pending {
        color: var(--muted);
        font-size: 0.78rem;
        font-weight: 500;
    }
    .shipping-meta {
        display: block;
        font-size: 0.72rem;
        color: var(--muted);
        margin-top: 0.15rem;
        font-weight: 400;
    }
    .shipping-error { color: #b91c1c; font-size: 0.78rem; }

    @keyframes shipping-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.45; }
    }
    .shipping-loading { animation: shipping-pulse 1.2s ease-in-out infinite; }

    .link-back {
        display: block; text-align: center; color: var(--muted);
        font-size: 0.82rem; margin-top: 0.85rem; padding: 0.4rem 0;
        transition: color 0.15s;
    }
    .link-back:hover { color: var(--accent); text-decoration: none; }

    /* ─── خلاصه تأیید نهایی (مرحله ۳) ─── */
    .confirm-summary {
        background: var(--paper);
        border-radius: var(--radius);
        padding: 1rem 1.15rem;
        margin-bottom: 1.25rem;
    }
    .confirm-summary dl {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 0.7rem 1.25rem;
        margin: 0;
        font-size: 0.88rem;
    }
    .confirm-summary dt {
        color: var(--muted);
        font-weight: 500;
        align-self: start;
    }
    .confirm-summary dd {
        margin: 0;
        color: var(--ink);
        font-weight: 500;
        word-break: break-word;
        line-height: 1.7;
    }
    .confirm-summary dd a { color: var(--accent); }
    .confirm-summary .total-row {
        margin-top: 0.7rem;
        padding-top: 0.7rem;
        border-top: 1px solid var(--divider);
    }
    .confirm-summary .total-row dd {
        color: var(--accent);
        font-weight: 700;
        font-size: 1rem;
    }

    /* ─── موبایل ─── */
    @media (max-width: 640px) {
        .wizard-steps {
            padding: 0.7rem 0.6rem;
            gap: 0;
        }
        .wizard-step {
            gap: 0.35rem;
            padding: 0 0.25rem;
            font-size: 0.74rem;
        }
        .wizard-step .step-num {
            width: 22px;
            height: 22px;
            font-size: 0.68rem;
        }
        .wizard-step .step-title .full  { display: none; }
        .wizard-step .step-title .short { display: inline; }

        .wizard-bar { min-width: 6px; }
        .wizard-panel { padding: 1.15rem; }
        .btn-primary, .btn-outline { padding: 0.65rem 1rem; font-size: 0.85rem; }
        .confirm-summary dl { grid-template-columns: 1fr; gap: 0.15rem 0; }
        .confirm-summary dt { margin-top: 0.6rem; }
        .confirm-summary dt:first-child { margin-top: 0; }
    }
</style>

<div class="checkout-page">

    <h1 class="page-title">تسویه حساب</h1>

    <div class="checkout-layout">

        {{-- نوار مراحل --}}
        <div class="wizard-steps" id="wizardSteps">
            <div class="wizard-step active" data-step="1">
                <span class="step-num">۱</span>
                <span class="step-title">
                    <span class="full">اطلاعات گیرنده</span>
                    <span class="short">گیرنده</span>
                </span>
            </div>
            <div class="wizard-bar" id="bar1"></div>
            <div class="wizard-step" data-step="2">
                <span class="step-num">۲</span>
                <span class="step-title">
                    <span class="full">آدرس و نقشه</span>
                    <span class="short">آدرس</span>
                </span>
            </div>
            <div class="wizard-bar" id="bar2"></div>
            <div class="wizard-step" data-step="3">
                <span class="step-num">۳</span>
                <span class="step-title">
                    <span class="full">تأیید نهایی</span>
                    <span class="short">تأیید</span>
                </span>
            </div>
        </div>

        {{-- خلاصه سفارش --}}
        <details class="summary" id="summaryDetails" open>
            <summary class="summary-head">
                <span>خلاصه سفارش</span>
                <span class="summary-total" id="summary-total-head">{{ number_format($total) }} تومان</span>
            </summary>
            <div class="summary-card">
                <h3>خلاصه سفارش</h3>

                <div class="summary-items">
                    @foreach($items as $item)
                        <div class="summary-item">
                            <div class="summary-item-img">
                                @if(!empty($item['image']))
                                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}">
                                @else
                                    —
                                @endif
                            </div>
                            <div class="summary-item-info">
                                <p class="title">{{ $item['title'] }}</p>
                                <span class="sub">{{ number_format($item['price']) }} × {{ $item['qty'] }}</span>
                            </div>
                            <div class="summary-item-total">
                                {{ number_format($item['price'] * $item['qty']) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="summary-amounts">
                    <div class="row">
                        <span>جمع سبد خرید</span>
                        <span>{{ number_format($subtotal) }} تومان</span>
                    </div>
                    <div class="row">
                        <span>هزینه ارسال</span>
                        <span id="shipping-display" class="shipping-pending" data-state="pending">
                            —
                        </span>
                    </div>
                    @if($discount > 0)
                        <div class="row discount">
                            <span>تخفیف</span>
                            <span>− {{ number_format($discount) }} تومان</span>
                        </div>
                    @endif
                    <div class="row total">
                        <span>مبلغ قابل پرداخت</span>
                        <span id="sidebar-total">{{ number_format($total) }} تومان</span>
                    </div>
                </div>

                <a href="{{ route('cart.index') }}" class="link-back">← بازگشت به سبد خرید</a>
            </div>
        </details>

        {{-- فرم اصلی --}}
        <div class="form-col">
            <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form"
                  onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='در حال ثبت...';">
                @csrf

                <input type="hidden" name="country" value="ایران">
                <input type="hidden" name="latitude"  id="input-lat" value="{{ $defaultLat }}">
                <input type="hidden" name="longitude" id="input-lng" value="{{ $defaultLng }}">

                {{-- ═══ مرحله ۱ ═══ --}}
                <div class="wizard-panel active" id="panel1">
                    <h2>اطلاعات تحویل گیرنده را به درستی وارد کنید.</h2>

                    @if($prefilledFromProfile)
                        <div class="prefilled-notice" id="prefilledNotice">
                            <span class="icon">✓</span>
                            <span class="text">
                                اطلاعات شما از {{ $lastOrder ? 'آخرین سفارش' : 'حساب کاربری' }} بازیابی شد. در صورت نیاز تغییر دهید.
                            </span>
                            <button type="button" class="dismiss" onclick="this.parentElement.remove()"
                                    aria-label="بستن">×</button>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="recipient_name">نام و نام خانوادگی</label>
                        <input type="text" name="recipient_name" id="recipient_name"
                               value="{{ $defaultRecipient }}"
                               required autocomplete="name">
                        @error('recipient_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">شماره تماس</label>
                            <input type="text" name="phone" id="phone"
                                   value="{{ $defaultPhone }}"
                                   required autocomplete="tel">
                            @error('phone')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="postal_code">کد پستی</label>
                            <input type="text" name="postal_code" id="postal_code"
                                   value="{{ $defaultPostal }}"
                                   inputmode="numeric" dir="ltr" required>
                            @error('postal_code')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="wizard-nav">
                        <span></span>
                        <button type="button" class="btn-primary" onclick="goToStep(2)">
                            مرحله بعد ←
                        </button>
                    </div>
                </div>

                {{-- ═══ مرحله ۲ ═══ --}}
                <div class="wizard-panel" id="panel2">
                    <h2>موقعیت خود را روی نقشه مشخص کنید.</h2>

                    <p class="map-hint">
                        📍 موقعیت دقیق خود را روی نقشه انتخاب کنید (کلیک یا جابه‌جایی نشانگر) و آدرس پستی را در فیلد زیر وارد کنید.
                    </p>

                    <div class="map-wrap">
                        <div id="checkout-map"></div>
                    </div>

                    <div class="form-group">
                        <label for="address_line1">آدرس پستی</label>
                        <textarea name="address_line1" id="address_line1" rows="3"
                                  placeholder="خیابان، کوچه، پلاک، واحد"
                                  required>{{ $defaultAddress1 }}</textarea>
                        @error('address_line1')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="address_line2">ادامه آدرس (اختیاری)</label>
                        <textarea name="address_line2" id="address_line2" rows="2">{{ $defaultAddress2 }}</textarea>
                        @error('address_line2')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="wizard-nav">
                        <button type="button" class="btn-outline" onclick="goToStep(1)">
                            → مرحله قبل
                        </button>
                        <button type="button" class="btn-primary" onclick="goToStep(3)">
                            مرحله بعد ←
                        </button>
                    </div>
                </div>

                {{-- ═══ مرحله ۳ ═══ --}}
                <div class="wizard-panel" id="panel3">
                    <h2>صحت اطلاعات وارد شده را تایید می‌کنید؟</h2>

                    {{-- خلاصه اطلاعات کاربر (با JS پر می‌شود) --}}
                    <div class="confirm-summary">
                        <dl>
                            <dt>نام و نام خانوادگی</dt>
                            <dd id="confirm-name">—</dd>

                            <dt>شماره تماس</dt>
                            <dd id="confirm-phone" dir="ltr" style="text-align:right;">—</dd>

                            <dt>کد پستی</dt>
                            <dd id="confirm-postal" dir="ltr" style="text-align:right;">—</dd>

                            <dt>آدرس</dt>
                            <dd id="confirm-address">—</dd>

                            <dt>موقعیت نقشه</dt>
                            <dd id="confirm-coords">—</dd>

                            <dt>هزینه ارسال</dt>
                            <dd id="confirm-shipping" class="shipping-pending">—</dd>

                            <div class="total-row" style="display:contents;">
                                <dt>مبلغ قابل پرداخت</dt>
                                <dd id="confirm-total">{{ number_format($total) }} تومان</dd>
                            </div>
                        </dl>
                    </div>

                    <p style="font-size:0.88rem; color:var(--muted); margin:0; line-height:1.9;">
                        اطلاعات وارد شده را بررسی کنید. هزینه ارسال بر اساس موقعیت انتخابی شما محاسبه شده و پس از ثبت سفارش قطعی می‌شود.
                    </p>

                    <div class="wizard-nav" style="border-top:0; padding-top:0; margin-top:1.5rem;">
                        <button type="button" class="btn-outline" onclick="goToStep(2)">
                            → مرحله قبل
                        </button>
                        <button type="submit" class="btn-primary" id="submit-order-btn" style="padding:0.85rem 1.75rem;">
                            ثبت سفارش و پرداخت
                        </button>
                    </div>
                </div>

            </form>
        </div>

    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
(function () {
    'use strict';

    /* ═══════ داده‌های پایه از سرور ═══════ */
    var SUBTOTAL          = {{ (int) $subtotal }};
    var DISCOUNT          = {{ (int) $discount }};
    var SHIPPING_EST_URL  = '{{ route('checkout.shipping-estimate') }}';
    var CSRF_TOKEN        = '{{ csrf_token() }}';

    /* ═══════ حالت سراسری هزینه ارسال ═══════ */
    var shippingState = {
        key:    null,
        result: null,
        loading: false,
    };

    /* ═══════ ویزارد ═══════ */
    var currentStep = 1;
    var totalSteps  = 3;

    window.goToStep = function (step) {
        if (step < 1 || step > totalSteps) return;
        if (step > currentStep && !validateStep(currentStep)) return;

        document.querySelectorAll('.wizard-panel').forEach(function (p) {
            p.classList.remove('active');
        });
        var panel = document.getElementById('panel' + step);
        if (panel) panel.classList.add('active');

        document.querySelectorAll('.wizard-step').forEach(function (s) {
            var num = parseInt(s.dataset.step, 10);
            s.classList.toggle('active', num === step);
            s.classList.toggle('done', num < step);
        });

        for (var i = 1; i < totalSteps; i++) {
            var bar = document.getElementById('bar' + i);
            if (bar) bar.classList.toggle('done', i < step);
        }

        currentStep = step;

        if (step === 2 && window.checkoutMap) {
            setTimeout(function () { window.checkoutMap.invalidateSize(); }, 100);
        }

        if (step === 3) {
            populateConfirmSummary();
            maybeFetchShipping();
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    function validateStep(step) {
        var panel = document.getElementById('panel' + step);
        if (!panel) return true;

        var valid = true;
        panel.querySelectorAll('[required]').forEach(function (field) {
            if (!field.value.trim()) {
                field.style.outline = '2px solid #b91c1c';
                field.style.outlineOffset = '1px';
                if (valid) field.focus();
                valid = false;
            } else {
                field.style.outline = '';
                field.style.outlineOffset = '';
            }
        });
        return valid;
    }

    /* ═══════ خلاصه تأیید نهایی ═══════ */
    function populateConfirmSummary() {
        var name    = getVal('recipient_name');
        var phone   = getVal('phone');
        var postal  = getVal('postal_code');
        var addr1   = getVal('address_line1');
        var addr2   = getVal('address_line2');
        var lat     = getVal('input-lat');
        var lng     = getVal('input-lng');

        setText('confirm-name',   name   || '—');
        setText('confirm-phone',  phone  || '—');
        setText('confirm-postal', postal || '—');

        var fullAddress = addr1;
        if (addr2) fullAddress += '، ' + addr2;
        setText('confirm-address', fullAddress || '—');

        var coordsEl = document.getElementById('confirm-coords');
        if (coordsEl) {
            if (lat && lng) {
                var url = 'https://www.openstreetmap.org/?mlat=' + lat +
                          '&mlon=' + lng + '#map=16/' + lat + '/' + lng;
                coordsEl.innerHTML =
                    '<a href="' + url + '" target="_blank" rel="noopener">' +
                    'مشاهده روی نقشه ↗' +
                    '</a>';
            } else {
                coordsEl.textContent = '—';
            }
        }
    }

    /* ═══════ استعلام هزینه ارسال ═══════ */
    function maybeFetchShipping() {
        var lat = getVal('input-lat');
        var lng = getVal('input-lng');

        if (!lat || !lng) {
            renderShippingUnavailable();
            return;
        }

        var key = lat + ',' + lng;

        if (shippingState.key === key && shippingState.result) {
            applyShippingResult(shippingState.result);
            return;
        }

        fetchShippingEstimate(lat, lng, key);
    }

    async function fetchShippingEstimate(lat, lng, key) {
        shippingState.loading = true;
        renderShippingLoading();
        setSubmitLoading(true);

        try {
            var res = await fetch(SHIPPING_EST_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ latitude: lat, longitude: lng }),
            });

            if (!res.ok) throw new Error('HTTP ' + res.status);

            var data = await res.json();

            shippingState.key     = key;
            shippingState.result  = data;
            shippingState.loading = false;

            applyShippingResult(data);

        } catch (e) {
            shippingState.loading = false;
            renderShippingError();
        } finally {
            setSubmitLoading(false);
        }
    }

    function applyShippingResult(data) {
        var cost     = parseInt(data.cost, 10) || 0;
        var distance = data.distance_km;
        var type     = data.type;

        var typeLabel = type === 'intra_city' ? 'درون‌شهری'
                      : type === 'inter_city' ? 'بین‌شهری'
                      : type === 'fallback'   ? 'پیش‌فرض'
                      : '';

        var shipEl = document.getElementById('shipping-display');
        if (shipEl) {
            shipEl.classList.remove('shipping-pending', 'shipping-loading', 'shipping-error');
            shipEl.removeAttribute('data-state');
            if (cost === 0) {
                shipEl.textContent = 'رایگان';
            } else {
                var html = formatMoney(cost);
                if (typeLabel && distance) {
                    html += ' <span class="shipping-meta">' + typeLabel + ' — ' + distance + ' کیلومتر</span>';
                }
                shipEl.innerHTML = html;
            }
        }

        var confirmShipEl = document.getElementById('confirm-shipping');
        if (confirmShipEl) {
            confirmShipEl.classList.remove('shipping-pending', 'shipping-loading', 'shipping-error');
            if (cost === 0) {
                confirmShipEl.textContent = 'رایگان';
            } else {
                confirmShipEl.textContent = formatMoney(cost)
                    + (typeLabel ? ' (' + typeLabel + ')' : '');
            }
        }

        var newTotal = SUBTOTAL + cost - DISCOUNT;
        setText('summary-total-head', formatMoney(newTotal));
        setText('sidebar-total',      formatMoney(newTotal));
        setText('confirm-total',      formatMoney(newTotal));
    }

    function renderShippingLoading() {
        var shipEl = document.getElementById('shipping-display');
        if (shipEl) {
            shipEl.classList.add('shipping-loading');
            shipEl.classList.remove('shipping-pending', 'shipping-error');
            shipEl.textContent = 'در حال محاسبه...';
        }
        var confirmShipEl = document.getElementById('confirm-shipping');
        if (confirmShipEl) {
            confirmShipEl.classList.add('shipping-loading');
            confirmShipEl.classList.remove('shipping-pending', 'shipping-error');
            confirmShipEl.textContent = 'در حال محاسبه...';
        }
    }

    function renderShippingError() {
        var shipEl = document.getElementById('shipping-display');
        if (shipEl) {
            shipEl.classList.remove('shipping-pending', 'shipping-loading');
            shipEl.classList.add('shipping-error');
            shipEl.textContent = 'خطا در محاسبه';
        }
        var confirmShipEl = document.getElementById('confirm-shipping');
        if (confirmShipEl) {
            confirmShipEl.classList.remove('shipping-pending', 'shipping-loading');
            confirmShipEl.classList.add('shipping-error');
            confirmShipEl.textContent = 'خطا در محاسبه هزینه';
        }
    }

    function renderShippingUnavailable() {
        var shipEl = document.getElementById('shipping-display');
        if (shipEl) {
            shipEl.classList.remove('shipping-loading', 'shipping-error');
            shipEl.classList.add('shipping-pending');
            shipEl.textContent = 'موقعیت انتخاب نشده';
        }
        var confirmShipEl = document.getElementById('confirm-shipping');
        if (confirmShipEl) {
            confirmShipEl.classList.remove('shipping-loading', 'shipping-error');
            confirmShipEl.classList.add('shipping-pending');
            confirmShipEl.textContent = 'موقعیت روی نقشه انتخاب نشده';
        }
    }

    function setSubmitLoading(loading) {
        var btn = document.getElementById('submit-order-btn');
        if (btn) btn.disabled = loading;
    }

    /* ═══════ کمکی‌ها ═══════ */
    function getVal(id) {
        var el = document.getElementById(id);
        return el ? el.value.trim() : '';
    }
    function setText(id, value) {
        var el = document.getElementById(id);
        if (el) el.textContent = value;
    }
    function formatMoney(n) {
        return new Intl.NumberFormat('en-US').format(n) + ' تومان';
    }

    /* ═══════ پاک کردن خطا هنگام تایپ ═══════ */
    document.querySelectorAll('#checkout-form [required]').forEach(function (field) {
        field.addEventListener('input', function () {
            if (this.value.trim()) {
                this.style.outline = '';
                this.style.outlineOffset = '';
            }
        });
    });

    /* ═══════ خلاصه سفارش: در موبایل جمع‌شده ═══════ */
    var summaryEl = document.getElementById('summaryDetails');
    if (summaryEl && window.innerWidth <= 900) {
        summaryEl.removeAttribute('open');
    }

    /* ═══════ نقشه Leaflet ═══════ */
    var mapEl = document.getElementById('checkout-map');
    if (!mapEl) return;

    var defaultLat = 30.29126;
    var defaultLng = 57.06754;

    var savedLat = document.getElementById('input-lat').value;
    var savedLng = document.getElementById('input-lng').value;
    var hasSaved = savedLat && savedLng;

    var initialLat  = hasSaved ? parseFloat(savedLat) : defaultLat;
    var initialLng  = hasSaved ? parseFloat(savedLng) : defaultLng;
    var initialZoom = hasSaved ? 15 : 6;

    var map = L.map('checkout-map', {
        center: [initialLat, initialLng],
        zoom: initialZoom,
        zoomControl: true,
    });
    window.checkoutMap = map;

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap',
    }).addTo(map);

    var marker = L.marker([initialLat, initialLng], {
        draggable: true,
        title: 'موقعیت خود را انتخاب کنید',
    }).addTo(map);

    /* مقدار اولیه: حتی بدون تعامل، معتبر ارسال می‌شود */
    document.getElementById('input-lat').value = initialLat.toFixed(7);
    document.getElementById('input-lng').value = initialLng.toFixed(7);

    function updateCoords(lat, lng) {
        document.getElementById('input-lat').value = lat.toFixed(7);
        document.getElementById('input-lng').value = lng.toFixed(7);
        shippingState.key    = null;
        shippingState.result = null;
    }

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateCoords(e.latlng.lat, e.latlng.lng);
    });

    marker.on('dragend', function () {
        var pos = marker.getLatLng();
        updateCoords(pos.lat, pos.lng);
    });

    setTimeout(function () { map.invalidateSize(); }, 200);

})();
</script>

@endsection
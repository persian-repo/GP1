@extends('layouts.front')

@section('title', 'پیگیری سفارش')

@section('content')

<style>
    .track-page { max-width: 480px; margin: 0 auto; padding: 2.5rem 0 1rem; }
    .track-card {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 2rem 1.75rem;
    }
    .track-head { text-align: center; margin-bottom: 1.75rem; }
    .track-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: var(--accent-light);
        color: var(--accent);
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 0.85rem;
    }
    .track-head h1 {
        font-size: 1.25rem;
        color: var(--ink);
        margin: 0 0 0.4rem;
        font-weight: 700;
    }
    .track-head p {
        font-size: 0.88rem;
        color: var(--muted);
        margin: 0;
    }
    .track-form { display: flex; flex-direction: column; gap: 1.15rem; }
    .form-group label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 0.4rem;
    }
    .form-group input {
        width: 100%;
        padding: 0.7rem 0.95rem;
        background: var(--paper);
        border: 0;
        border-radius: var(--radius);
        font-size: 0.92rem;
        color: var(--ink);
        font-family: inherit;
    }
    .form-group input::placeholder { color: #a8a8a4; }
    .form-group input:focus { outline: 2px solid var(--accent); outline-offset: 1px; }
    .form-error {
        display: block;
        margin-top: 0.35rem;
        font-size: 0.78rem;
        color: #b91c1c;
    }
    .btn-submit {
        width: 100%;
        padding: 0.8rem;
        background: var(--accent);
        color: #fff;
        border: 0;
        border-radius: var(--radius);
        font-size: 0.92rem;
        font-weight: 700;
        cursor: pointer;
        margin-top: 0.25rem;
        transition: background 0.15s;
    }
    .btn-submit:hover { background: var(--accent-dark); }
    .track-help {
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--divider);
        font-size: 0.78rem;
        color: var(--muted);
        text-align: center;
        line-height: 1.85;
    }
    @media (max-width: 640px) {
        .track-page { padding: 1.25rem 0; }
        .track-card { padding: 1.5rem 1.15rem; }
        .track-head h1 { font-size: 1.1rem; }
    }
</style>

<div class="track-page">
    <div class="track-card">

        <div class="track-head">
            <div class="track-icon">⌕</div>
            <h1>پیگیری سفارش</h1>
            <p>کد رهگیری خود را وارد کنید.</p>
        </div>

        <form method="POST" action="{{ route('orders.show') }}" class="track-form">
            @csrf

            <div class="form-group">
                <label for="tracking_code">کد رهگیری</label>
                <input type="text"
                       name="tracking_code"
                       id="tracking_code"
                       value="{{ old('tracking_code') }}"
                       placeholder="مثلاً AJ7I-PX23"
                       required
                       autocomplete="off">
                @error('tracking_code')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-submit">جستجوی سفارش</button>
        </form>

        <p class="track-help">
            کد رهگیری پس از ثبت سفارش به شما نمایش داده شده است.<br>
            در صورت فراموشی، ایمیل خود را بررسی کنید.
        </p>

    </div>
</div>

@endsection
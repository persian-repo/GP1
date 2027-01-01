@extends('layouts.front')

@section('title', 'ورود / ثبت‌نام | ' . config('app.name'))

@section('content')

<style>
    .auth-page { max-width: 420px; margin: 0 auto; padding: 2.5rem 0 1rem; }
    .auth-card {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 2rem 1.75rem;
    }
    .auth-head { text-align: center; margin-bottom: 1.75rem; }
    .auth-icon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 52px; height: 52px; border-radius: 50%;
        background: var(--accent-light); color: var(--accent);
        font-size: 1.4rem; font-weight: 700;
        margin-bottom: 0.85rem;
    }
    .auth-head h1 { font-size: 1.2rem; color: var(--ink); margin: 0 0 0.4rem; font-weight: 700; }
    .auth-head p  { font-size: 0.86rem; color: var(--muted); margin: 0; line-height: 1.8; }
    .auth-form { display: flex; flex-direction: column; gap: 1.1rem; }
    .form-group label {
        display: block; font-size: 0.85rem; font-weight: 700;
        color: var(--ink); margin-bottom: 0.4rem;
    }
    .form-group input {
        width: 100%;
        padding: 0.75rem 0.95rem;
        background: var(--paper);
        border: 0; border-radius: var(--radius);
        font-size: 0.95rem; color: var(--ink);
        font-family: inherit; direction: ltr; text-align: center;
        letter-spacing: 0.15em;
    }
    .form-group input::placeholder { color: #a8a8a4; letter-spacing: normal; }
    .form-group input:focus { outline: 2px solid var(--accent); outline-offset: 1px; }
    .form-error {
        display: block; margin-top: 0.35rem;
        font-size: 0.78rem; color: #b91c1c;
    }
    .btn-submit {
        width: 100%;
        padding: 0.85rem;
        background: var(--accent); color: #fff;
        border: 0; border-radius: var(--radius);
        font-size: 0.95rem; font-weight: 700;
        cursor: pointer; transition: background 0.15s;
    }
    .btn-submit:hover { background: var(--accent-dark); }
    .auth-help {
        margin-top: 1.5rem; padding-top: 1.25rem;
        border-top: 1px solid var(--divider);
        font-size: 0.78rem; color: var(--muted);
        text-align: center; line-height: 1.85;
    }
    .auth-help a { color: var(--accent); }
</style>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-head">
            <div class="auth-icon">✆</div>
            <h1>ورود / ثبت‌نام</h1>
            <p>شماره تلفن خود را وارد کنید. برای شما یک کد تأیید پیامک می‌کنیم.</p>
        </div>

        <form method="POST" action="{{ route('login.send') }}" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="phone">شماره تلفن همراه</label>
                <input type="tel"
                       name="phone"
                       id="phone"
                       value="{{ old('phone') }}"
                       placeholder="09xxxxxxxxx"
                       inputmode="numeric"
                       autocomplete="tel"
                       autofocus
                       required>
                @error('phone')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-submit">دریافت کد تأیید</button>
        </form>

        <p class="auth-help">
            با ورود، <a href="#">شرایط استفاده</a> و
            <a href="#">حریم خصوصی</a> جی‌پرایم را می‌پذیرید.
        </p>

    </div>
</div>

@endsection
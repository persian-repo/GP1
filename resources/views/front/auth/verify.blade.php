@extends('layouts.front')

@section('title', 'تأیید کد | ' . config('app.name'))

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
        font-size: 1.3rem; font-weight: 700; margin-bottom: 0.85rem;
    }
    .auth-head h1 { font-size: 1.2rem; color: var(--ink); margin: 0 0 0.4rem; font-weight: 700; }
    .auth-head p  { font-size: 0.86rem; color: var(--muted); margin: 0; line-height: 1.8; }
    .auth-head .phone { color: var(--ink); font-weight: 700; direction: ltr; display: inline-block; }

    /* ─── OTP split input ─── */
    .otp-boxes {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin: 1.25rem 0;
        direction: ltr;
    }
    .otp-boxes input {
        width: 46px; height: 56px;
        background: var(--paper);
        border: 0; border-radius: var(--radius);
        font-size: 1.4rem; font-weight: 700;
        text-align: center;
        color: var(--accent);
        font-family: inherit;
        transition: background 0.15s;
    }
    .otp-boxes input:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }
    .otp-boxes input.filled { background: var(--accent-light); }

    .form-error {
        display: block; text-align: center;
        margin: 0.35rem 0 0.75rem;
        font-size: 0.8rem; color: #b91c1c;
    }

    .btn-submit {
        width: 100%; padding: 0.85rem;
        background: var(--accent); color: #fff;
        border: 0; border-radius: var(--radius);
        font-size: 0.95rem; font-weight: 700;
        cursor: pointer; transition: background 0.15s;
    }
    .btn-submit:hover { background: var(--accent-dark); }
    .btn-submit:disabled { opacity: 0.6; cursor: wait; }

    .auth-actions {
        display: flex; justify-content: space-between;
        align-items: center; gap: 0.75rem;
        margin-top: 1.25rem; padding-top: 1.25rem;
        border-top: 1px solid var(--divider);
        font-size: 0.82rem;
        flex-wrap: wrap;
    }
    .auth-actions a, .auth-actions button {
        background: none; border: 0; padding: 0;
        color: var(--accent); font-weight: 700;
        cursor: pointer; font-family: inherit;
        font-size: 0.82rem;
    }
    .auth-actions a:hover, .auth-actions button:hover { color: var(--accent-dark); }
    .auth-actions button:disabled { color: var(--muted); cursor: not-allowed; }

    @media (max-width: 400px) {
        .otp-boxes input { width: 42px; height: 52px; font-size: 1.25rem; }
    }
</style>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-head">
            <div class="auth-icon">✓</div>
            <h1>کد تأیید را وارد کنید</h1>
            <p>کد به شماره <span class="phone">{{ $phone }}</span> ارسال شد.</p>
        </div>

        <form method="POST" action="{{ route('login.verify.post') }}"
              id="verify-form"
              onsubmit="combineCode(); var b=this.querySelector('.btn-submit');b.disabled=true;b.textContent='در حال تأیید...';">
            @csrf
            <input type="hidden" name="code" id="code-hidden">

            <div class="otp-boxes" id="otp-boxes">
                @for($i = 0; $i < 5; $i++)
                    <input type="tel"
                           inputmode="numeric"
                           maxlength="1"
                           autocomplete="one-time-code"
                           data-index="{{ $i }}"
                           autofocus="{{ $i === 0 ? 'autofocus' : '' }}">
                @endfor
            </div>

            @error('code')
                <span class="form-error">{{ $message }}</span>
            @enderror

            <button type="submit" class="btn-submit">تأیید و ورود</button>
        </form>

        <div class="auth-actions">
            <a href="{{ route('login') }}">تغییر شماره</a>

            <form method="POST" action="{{ route('login.resend') }}" id="resend-form">
                @csrf
                <button type="submit" id="resend-btn" disabled>
                    ارسال دوباره (<span id="countdown">۹۰</span>)
                </button>
            </form>
        </div>

    </div>
</div>

<script>
(function () {
    var boxes = document.querySelectorAll('#otp-boxes input');
    var hidden = document.getElementById('code-hidden');

    // تبدیل ارقام فارسی
    function toEnDigit(s) {
        return s.replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
                .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));
    }

    boxes.forEach(function (box, i) {
        box.addEventListener('input', function () {
            this.value = toEnDigit(this.value).replace(/\D/g, '').slice(0, 1);
            this.classList.toggle('filled', this.value.length === 1);

            if (this.value && i < boxes.length - 1) {
                boxes[i + 1].focus();
            }
        });

        box.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && !this.value && i > 0) {
                boxes[i - 1].focus();
            }
            if (e.key === 'ArrowLeft' && i < boxes.length - 1) boxes[i + 1].focus();
            if (e.key === 'ArrowRight' && i > 0) boxes[i - 1].focus();
        });

        box.addEventListener('paste', function (e) {
            e.preventDefault();
            var text = toEnDigit(e.clipboardData.getData('text')).replace(/\D/g, '');
            for (var k = 0; k < boxes.length && k < text.length; k++) {
                boxes[k].value = text[k];
                boxes[k].classList.add('filled');
            }
            var next = Math.min(text.length, boxes.length - 1);
            boxes[next].focus();
        });
    });

    window.combineCode = function () {
        var code = Array.from(boxes).map(b => b.value).join('');
        hidden.value = code;
    };

    // ارسال خودکار پس از پر شدن همه خانه‌ها
    boxes[boxes.length - 1].addEventListener('input', function () {
        var all = Array.from(boxes).every(b => b.value.length === 1);
        if (all) {
            setTimeout(function () {
                combineCode();
                document.getElementById('verify-form').requestSubmit();
            }, 100);
        }
    });

    // Focus اول
    boxes[0].focus();

    // شمارش معکوس resend
    var countdown = 90;
    var btn = document.getElementById('resend-btn');
    var span = document.getElementById('countdown');

    function tick() {
        countdown--;
        span.textContent = countdown;
        if (countdown > 0) {
            setTimeout(tick, 1000);
        } else {
            btn.disabled = false;
            btn.innerHTML = 'ارسال دوباره';
        }
    }
    setTimeout(tick, 1000);
})();
</script>

@endsection
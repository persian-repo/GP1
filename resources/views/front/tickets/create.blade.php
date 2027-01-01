@extends('layouts.front')

@section('title', 'تیکت جدید | ' . config('app.name'))

@section('content')

<style>
    .tk-page { max-width: 720px; margin: 0 auto; padding: 1.75rem 0 1rem; }

    .page-head {
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--divider);
    }
    .page-head h1 {
        font-size: 1.25rem;
        color: var(--ink);
        position: relative;
        padding-right: 0.9rem;
        margin: 0;
        font-weight: 700;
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

    .form-card {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
    }

    .form-group { margin-bottom: 1.1rem; }
    .form-group label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 0.4rem;
    }
    .form-group .required { color: #b91c1c; }
    .form-group input[type="text"],
    .form-group input[type="file"],
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.65rem 0.9rem;
        background: var(--paper);
        border: 0;
        border-radius: var(--radius);
        font-size: 0.88rem;
        color: var(--ink);
        font-family: inherit;
    }
    .form-group textarea { resize: vertical; min-height: 140px; }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    @media (max-width: 600px) {
        .form-row { grid-template-columns: 1fr; }
    }

    .form-error {
        display: block;
        font-size: 0.78rem;
        color: #b91c1c;
        margin-top: 0.3rem;
    }

    .file-hint {
        font-size: 0.75rem;
        color: var(--muted);
        margin-top: 0.35rem;
    }

    .form-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid var(--divider);
    }
    .btn-submit {
        padding: 0.7rem 1.5rem;
        background: var(--accent);
        color: #fff;
        border: 0;
        border-radius: var(--radius);
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-submit:hover { background: var(--accent-dark); }
    .btn-submit:disabled { opacity: 0.6; cursor: wait; }
    .btn-cancel {
        padding: 0.7rem 1.25rem;
        background: var(--paper);
        color: var(--muted);
        border-radius: var(--radius);
        font-size: 0.9rem;
        text-decoration: none;
    }
    .btn-cancel:hover { background: #ececea; color: var(--ink); }
</style>

<div class="tk-page">

    <div class="page-head">
        <h1>تیکت جدید</h1>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('tickets.store') }}"
              enctype="multipart/form-data"
              onsubmit="var b=this.querySelector('.btn-submit');b.disabled=true;b.textContent='در حال ارسال...';">
            @csrf

            <div class="form-group">
                <label for="subject">موضوع <span class="required">*</span></label>
                <input type="text" name="subject" id="subject"
                       value="{{ old('subject') }}" maxlength="255" required
                       placeholder="خلاصه‌ای از مشکل خود را بنویسید">
                @error('subject')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="priority">اولویت <span class="required">*</span></label>
                    <select name="priority" id="priority" required>
                        <option value="low"    @selected(old('priority') === 'low')>کم</option>
                        <option value="normal" @selected(old('priority', 'normal') === 'normal')>عادی</option>
                        <option value="high"   @selected(old('priority') === 'high')>فوری</option>
                    </select>
                    @error('priority')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="order_id">سفارش مرتبط (اختیاری)</label>
                    <select name="order_id" id="order_id">
                        <option value="">— بدون سفارش —</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>
                                {{ $order->tracking_code }} — {{ $order->created_at?->format('Y/m/d') }}
                            </option>
                        @endforeach
                    </select>
                    @error('order_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="message">متن پیام <span class="required">*</span></label>
                <textarea name="message" id="message" maxlength="5000" required
                          placeholder="شرح کامل مشکل، جزئیات و هرگونه توضیحی که به حل سریع‌تر کمک می‌کند...">{{ old('message') }}</textarea>
                @error('message')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="attachments">فایل پیوست (اختیاری)</label>
                <input type="file" name="attachments[]" id="attachments"
                       accept=".jpg,.jpeg,.png,.webp,.pdf,.zip,.txt" multiple>
                <div class="file-hint">حداکثر ۵ فایل، هر فایل تا ۵ مگابایت (jpg, png, pdf, zip, txt)</div>
                @error('attachments.*')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('tickets.index') }}" class="btn-cancel">انصراف</a>
                <button type="submit" class="btn-submit">ارسال تیکت</button>
            </div>
        </form>
    </div>

</div>

@endsection
@extends('layouts.front')

@section('title', 'ویرایش پروفایل | ' . config('app.name'))

@section('content')

<style>
    .profile-page { max-width: 540px; margin: 0 auto; padding: 1.75rem 0 1rem; }
    .page-head { margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--divider); }
    .page-head h1 {
        font-size: 1.25rem; color: var(--ink);
        margin: 0; padding-right: 0.9rem; position: relative; font-weight: 700;
    }
    .page-head h1::before {
        content: ""; position: absolute; right: 0; top: 0.35em; bottom: 0.35em;
        width: 3px; background: var(--accent); border-radius: 2px;
    }
    .form-card {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
    }
    .form-group { margin-bottom: 1.1rem; }
    .form-group label {
        display: block; font-size: 0.85rem; font-weight: 700;
        color: var(--ink); margin-bottom: 0.4rem;
    }
    .form-group input {
        width: 100%; padding: 0.65rem 0.9rem;
        background: var(--paper); border: 0; border-radius: var(--radius);
        font-size: 0.9rem; color: var(--ink); font-family: inherit;
    }
    .form-group input:focus { outline: 2px solid var(--accent); outline-offset: 1px; }
    .form-group input[disabled] { opacity: 0.6; cursor: not-allowed; }
    .form-hint { display: block; font-size: 0.75rem; color: var(--muted); margin-top: 0.35rem; }
    .form-error { display: block; margin-top: 0.35rem; font-size: 0.78rem; color: #b91c1c; }
    .form-actions {
        display: flex; justify-content: flex-end;
        margin-top: 1.5rem; padding-top: 1rem;
        border-top: 1px solid var(--divider);
    }
    .btn-submit {
        padding: 0.7rem 1.5rem;
        background: var(--accent); color: #fff;
        border: 0; border-radius: var(--radius);
        font-size: 0.9rem; font-weight: 700; cursor: pointer;
    }
    .btn-submit:hover { background: var(--accent-dark); }
</style>

<div class="profile-page">

    <div class="page-head">
        <h1>ویرایش پروفایل</h1>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('account.profile.update') }}">
            @csrf @method('PATCH')

            <div class="form-group">
                <label for="phone">شماره تلفن</label>
                <input type="text" id="phone" value="{{ $user->phone }}" disabled dir="ltr">
                <span class="form-hint">شماره تلفن قابل ویرایش نیست و با آن وارد می‌شوید.</span>
            </div>

            <div class="form-group">
                <label for="name">نام و نام خانوادگی</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                       autocomplete="name">
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email">ایمیل (اختیاری)</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                       dir="ltr" autocomplete="email">
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">ذخیره تغییرات</button>
            </div>
        </form>
    </div>

</div>

@endsection
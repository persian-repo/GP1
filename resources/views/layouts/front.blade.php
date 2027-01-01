@php
    $cartCount = $cartCount ?? 0;
@endphp

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent:       {{ setting('theme.accent_color', '#176B75') }};
            --accent-dark:  {{ setting('theme.accent_dark', '#104A52') }};
            --accent-light: {{ setting('theme.accent_light', '#258B91') }};
            --radius:       {{ setting('theme.radius', '6px') }};
        }

        @if(setting('theme.button_style', 'solid') === 'outline')
            .btn-primary, .btn-checkout, .btn-cart, .btn-submit, .btn-apply,
            .pf-btn-primary, .pc-btn-add, .btn-add, .btn-new,
            .hero-btn, .blog-hero-btn {
                background: transparent !important;
                color: var(--accent) !important;
                border: 2px solid var(--accent) !important;
            }
        @elseif(setting('theme.button_style', 'solid') === 'soft')
            .btn-primary, .btn-checkout, .btn-cart, .btn-submit, .btn-apply,
            .pf-btn-primary, .pc-btn-add, .btn-add, .btn-new,
            .hero-btn, .blog-hero-btn {
                background: var(--accent-light) !important;
                color: var(--accent-dark) !important;
                border: 0 !important;
            }
        @endif

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Vazirmatn', Tahoma, sans-serif;
            margin: 0; padding: 0;
            line-height: 1.75;
            color: var(--ink);
            background: var(--paper);
        }
        h1, h2, h3, h4 { margin: 0; line-height: 1.4; font-weight: 700; }
        p { margin: 0 0 0.75rem; }
        a { color: var(--accent); text-decoration: none; }
        a:hover { color: var(--accent-dark); text-decoration: underline; }
        img { max-width: 100%; height: auto; display: block; }
        button { font-family: inherit; cursor: pointer; }
        input, select, textarea { font-family: inherit; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 1rem; }

        /* ═══════ هدر ═══════ */
        .site-header {
            background: var(--surface);
            padding: 0.75rem 0;
            position: sticky;
            top: 0;
            z-index: 40;
            box-shadow: 0 1px 0 var(--divider);
        }
        .header-inner {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1rem; flex-wrap: nowrap;
        }
        .brand {
            font-size: 1.15rem; font-weight: 700; color: var(--ink);
            flex-shrink: 0;
        }
        .brand:hover { color: var(--accent); text-decoration: none; }
        .main-nav ul {
            display: flex; gap: 1.75rem;
            list-style: none; margin: 0; padding: 0;
        }
        .main-nav a { color: var(--muted); font-size: 0.9rem; }
        .main-nav a:hover { color: var(--accent); text-decoration: none; }

        .header-actions {
            display: flex; align-items: center; gap: 0.25rem;
            flex-shrink: 0;
        }
        .icon-btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.45rem 0.75rem;
            background: transparent; border: 0;
            border-radius: var(--radius);
            color: var(--ink);
            font-size: 0.85rem;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
            text-decoration: none;
        }
        .icon-btn:hover { background: var(--paper); color: var(--accent); text-decoration: none; }
        .icon-btn svg { width: 18px; height: 18px; flex-shrink: 0; }
        .btn-accent {
            background: var(--accent);
            color: #fff;
            padding: 0.5rem 0.9rem;
        }
        .btn-accent:hover { background: var(--accent-dark); color: #fff; }

        /* ─── آواتار کاربر ─── */
        .account-menu { position: relative; }
        .account-trigger { position: relative; }
        .user-avatar {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px;
            background: var(--accent); color: #fff;
            border-radius: 50%;
            font-weight: 700;
            font-size: 0.78rem;
            flex-shrink: 0;
        }
        .account-dropdown {
            position: absolute; top: calc(100% + 6px); left: 0;
            min-width: 200px;
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            padding: 0.4rem;
            z-index: 60;
        }
        .account-dropdown a,
        .account-dropdown button {
            display: block; width: 100%;
            padding: 0.6rem 0.85rem;
            text-align: right;
            background: none; border: 0;
            border-radius: var(--radius);
            color: var(--ink);
            font-size: 0.85rem;
            font-family: inherit;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
        }
        .account-dropdown a:hover,
        .account-dropdown button:hover {
            background: var(--paper);
            color: var(--accent);
            text-decoration: none;
        }
        .account-dropdown hr {
            border: 0; border-top: 1px solid var(--divider);
            margin: 0.4rem 0;
        }
        .account-dropdown button[type="submit"]:hover {
            color: #991b1b;
            background: #fee2e2;
        }

        /* ─── سبد با بج ─── */
        .cart-link { position: relative; }
        .cart-badge {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 18px; height: 18px; padding: 0 5px;
            background: var(--accent); color: #fff;
            font-size: 0.68rem; font-weight: 700;
            border-radius: 9px;
            line-height: 1;
        }
        .cart-badge.hidden { display: none; }

        /* ═══════ محتوا ═══════ */
        .main-content { padding: 2rem 0; min-height: 60vh; }

        /* ═══════ فوتر ═══════ */
        .site-footer {
            background: var(--surface);
            padding: 2.5rem 0 1.75rem;
            margin-top: 3rem;
            font-size: 0.9rem;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2.5rem;
        }
        .footer-grid h4 { font-size: 0.95rem; margin-bottom: 0.9rem; color: var(--ink); }
        .footer-grid ul { list-style: none; margin: 0; padding: 0; }
        .footer-grid li { margin-bottom: 0.55rem; font-size: 0.85rem; color: var(--muted); }
        .footer-grid a { color: var(--muted); }
        .footer-grid a:hover { color: var(--accent); text-decoration: none; }
        .footer-bottom {
            margin-top: 2rem; padding-top: 1.25rem;
            border-top: 1px solid var(--divider);
            font-size: 0.8rem; color: var(--muted);
            text-align: center;
        }

        /* ═══════ پیام‌ها ═══════ */
        .flash {
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
            border-radius: var(--radius);
            font-size: 0.9rem;
        }
        .flash-success { background: #d1fae5; color: #065f46; }
        .flash-error   { background: #fee2e2; color: #991b1b; }

        /* ═══════ مودال جستجو ═══════ */
        .search-modal {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 100;
            align-items: center; justify-content: center;
            padding: 1rem;
        }
        .search-modal.open { display: flex; }
        .search-panel {
            background: var(--surface);
            padding: 1.75rem;
            width: 100%;
            max-width: 480px;
            border-radius: var(--radius-lg);
        }
        .search-panel label {
            display: block; margin-bottom: 0.65rem;
            font-weight: 700; font-size: 0.95rem;
        }
        .search-panel input {
            width: 100%;
            padding: 0.7rem 0.9rem;
            background: var(--paper);
            border: 0;
            border-radius: var(--radius);
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: var(--ink);
        }
        .search-panel input:focus { outline: 2px solid var(--accent); outline-offset: 1px; }
        .search-panel .row { display: flex; gap: 0.5rem; }
        .search-panel .row button {
            flex: 1;
            padding: 0.65rem;
            border: 0;
            border-radius: var(--radius);
            font-size: 0.9rem;
            font-weight: 700;
            transition: background 0.15s, color 0.15s;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-dark); }
        .btn-plain { background: var(--paper); color: var(--ink); }
        .btn-plain:hover { background: #ececea; }

        /* ═══════ ناوبری موبایل ═══════ */
        .bottom-nav { display: none; }

        @media (max-width: 768px) {
            .main-nav { display: none; }
            .hide-mobile { display: none !important; }

            .site-header { padding: 0.6rem 0; }
            .header-inner { gap: 0.5rem; }
            .brand { font-size: 1.05rem; }
            .icon-btn { padding: 0.5rem; }
            .icon-btn svg { width: 20px; height: 20px; }
            .btn-accent { padding: 0.5rem 0.7rem; }

            .bottom-nav {
                display: flex;
                position: fixed;
                left: 0; right: 0; bottom: 0;
                background: var(--surface);
                border-top: 1px solid var(--divider);
                z-index: 50;
                height: calc(var(--bottom-nav-h) + env(safe-area-inset-bottom, 0px));
                padding-bottom: env(safe-area-inset-bottom, 0px);
                box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.04);
            }

            .bottom-nav-item {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                padding: 6px 4px 4px;
                font-size: 0.68rem;
                font-weight: 500;
                color: var(--muted);
                text-decoration: none;
                background: none;
                border: 0;
                font-family: inherit;
                cursor: pointer;
                position: relative;
                transition: color 0.15s;
                -webkit-tap-highlight-color: transparent;
            }
            .bottom-nav-item:hover {
                color: var(--accent);
                text-decoration: none;
            }
            .bottom-nav-item svg {
                width: 22px;
                height: 22px;
                flex-shrink: 0;
                transition: transform 0.15s;
            }
            .bottom-nav-item:active svg {
                transform: scale(0.9);
            }
            .bottom-nav-item.active {
                color: var(--accent);
                font-weight: 700;
            }
            .bottom-nav-item.active::before {
                content: "";
                position: absolute;
                top: 0;
                right: 50%;
                transform: translateX(50%);
                width: 24px;
                height: 3px;
                background: var(--accent);
                border-radius: 0 0 3px 3px;
            }

            /* بج سبد در نوار پایین */
            .nav-badge {
                position: absolute;
                top: 4px;
                right: calc(50% - 18px);
                min-width: 16px;
                height: 16px;
                padding: 0 4px;
                background: var(--accent);
                color: #fff;
                font-size: 0.6rem;
                font-weight: 700;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                line-height: 1;
                border: 1.5px solid var(--surface);
            }
            .nav-badge.hidden { display: none; }

            body {
                padding-bottom: calc(var(--bottom-nav-h) + env(safe-area-inset-bottom, 0px));
            }
        }
    </style>
</head>
<body>

{{-- ═══════ هدر ═══════ --}}
<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand">جی پرایم</a>

        <nav class="main-nav">
            <ul>
                <li><a href="{{ route('categories.index') }}">دسته‌بندی‌ها</a></li>
                <li><a href="{{ route('blog.index') }}">مجله</a></li>
                <li><a href="https://gprime.ir/demos">نمایشگاه</a></li>
                <li><a href="{{ route('orders.track') }}">پیگیری سفارش</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            {{-- جستجو (دسکتاپ) --}}
            <button type="button" class="icon-btn hide-mobile" onclick="openSearch()" aria-label="جستجو">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span>جستجو</span>
            </button>

            {{-- حساب / ورود --}}
            @auth
                <div class="account-menu" id="accountMenu">
                    <button type="button" class="icon-btn account-trigger"
                            onclick="toggleAccountMenu()"
                            aria-label="حساب کاربری">
                        <span class="user-avatar">{{ mb_substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
                        <span class="hide-mobile">{{ auth()->user()->name ?? 'حساب من' }}</span>
                    </button>

                    <div class="account-dropdown" id="accountDropdown" hidden>
                        <a href="{{ route('account.dashboard') }}">داشبورد</a>
                        <a href="{{ route('account.orders') }}">سفارش‌های من</a>
                        <a href="{{ route('tickets.index') }}">تیکت‌ها</a>
                        <a href="{{ route('account.profile') }}">ویرایش پروفایل</a>
                        <hr>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">خروج</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="icon-btn btn-accent">
                    <span class="hide-mobile">ورود / ثبت‌نام</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </a>
            @endauth

            {{-- سبد خرید --}}
            <a href="{{ route('cart.index') }}" class="icon-btn cart-link" aria-label="سبد خرید">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
                <span class="hide-mobile">سبد</span>
                <span class="cart-badge {{ $cartCount < 1 ? 'hidden' : '' }}">{{ $cartCount }}</span>
            </a>
        </div>
    </div>
</header>

{{-- ═══════ محتوا ═══════ --}}
<main class="main-content">
    <div class="container">
        @if(session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash flash-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</main>

{{-- ═══════ فوتر ═══════ --}}
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>درباره جی پرایم</h4>
                <p style="font-size:0.85rem; color:var(--muted); text-align:justify;">
                    فروشگاه مدرن با تمرکز بر ارائه بهترین تجربه خرید آنلاین، تضمین کیفیت اصالت کالا و ارسال سریع به سراسر ایران.
                </p>
            </div>
            <div>
                <h4>دسترسی سریع</h4>
                <ul>
                    <li><a href="{{ route('categories.index') }}">دسته‌بندی محصولات</a></li>
                    <li><a href="{{ route('blog.index') }}">مجله جی پرایم</a></li>
                    <li><a href="{{ route('orders.track') }}">پیگیری سفارشات</a></li>
                </ul>
            </div>
            <div>
                <h4>حساب کاربری</h4>
                <ul>
                    <li><a href="{{ route('account.dashboard') }}">داشبورد</a></li>
                    <li><a href="{{ route('account.orders') }}">سفارش‌های من</a></li>
                    <li><a href="{{ route('tickets.index') }}">تیکت‌های پشتیبانی</a></li>
                    <li><a href="{{ route('account.profile') }}">ویرایش پروفایل</a></li>
                </ul>
            </div>
            <div>
                <h4>ارتباط با ما</h4>
                <ul>
                    <li dir="ltr" style="text-align:right;">0910 786 2283</li>
                    <li><a href="mailto:support@gprime.ir">support@gprime.ir</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            © ۱۴۰۴ جی پرایم. تمامی حقوق محفوظ است.
        </div>
    </div>
</footer>

{{-- ═══════ ناوبری موبایل ═══════ --}}
<nav class="bottom-nav" aria-label="ناوبری اصلی">
    <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span>خانه</span>
    </a>

    <a href="{{ route('categories.index') }}" class="bottom-nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                  d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
        </svg>
        <span>دسته‌ها</span>
    </a>

    <button type="button" class="bottom-nav-item" onclick="openSearch()" aria-label="جستجو">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <span>جستجو</span>
    </button>

    <a href="{{ route('cart.index') }}" class="bottom-nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
        </svg>
        <span>سبد</span>
        <span class="nav-badge {{ $cartCount < 1 ? 'hidden' : '' }}">{{ $cartCount }}</span>
    </a>

    @auth
        <a href="{{ route('account.dashboard') }}"
           class="bottom-nav-item {{ request()->routeIs('account.*') || request()->routeIs('tickets.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>حساب من</span>
        </a>
    @else
        <a href="{{ route('login') }}"
           class="bottom-nav-item {{ request()->routeIs('login*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>ورود</span>
        </a>
    @endauth
</nav>

{{-- ═══════ مودال جستجو ═══════ --}}
<div class="search-modal" id="searchModal">
    <div class="search-panel">
        <form action="{{ route('search') }}" method="GET">
            <label for="searchInput">جستجوی کالا</label>
            <input id="searchInput" type="search" name="q" placeholder="نام محصول، برند یا دسته‌بندی...">
            <div class="row">
                <button type="submit" class="btn-primary">جستجو</button>
                <button type="button" class="btn-plain" onclick="closeSearch()">بستن</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    'use strict';

    /* ═══════ مودال جستجو ═══════ */
    var modal = document.getElementById('searchModal');
    var input = document.getElementById('searchInput');

    window.openSearch = function () {
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        setTimeout(function () { input && input.focus(); }, 50);
    };
    window.closeSearch = function () {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    };

    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeSearch();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeSearch();
    });

    /* ═══════ منوی حساب ═══════ */
    window.toggleAccountMenu = function () {
        var dropdown = document.getElementById('accountDropdown');
        if (!dropdown) return;
        dropdown.hidden = !dropdown.hidden;
    };

    document.addEventListener('click', function (e) {
        var menu = document.getElementById('accountMenu');
        var dropdown = document.getElementById('accountDropdown');
        if (!menu || !dropdown || dropdown.hidden) return;
        if (!menu.contains(e.target)) dropdown.hidden = true;
    });
})();
</script>

</body>
</html>
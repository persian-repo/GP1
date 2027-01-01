<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aurora Commerce')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        rel="preload"
        href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;800&display=swap"
        as="style"
        onload="this.onload=null;this.rel='stylesheet'"
    >
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;800&display=swap"
            rel="stylesheet"
        >
    </noscript>

    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-900 antialiased" x-data="{ mobileMenuOpen: false, searchOpen: false }">

    {{-- Top Navbar --}}
    <nav class="sticky top-0 z-50 backdrop-blur-xl bg-white/80 border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">

            {{-- Logo --}}
            <a href="/" class="font-extrabold text-xl text-stone-800 whitespace-nowrap">جی پرایم</a>

            {{-- Desktop Links --}}
            <div class="hidden lg:flex items-center gap-6 text-sm font-medium text-stone-700">
                <a href="{{ route('categories.index') }}" class="hover:text-stone-900 transition">دسته‌بندی‌ها</a>
                <a href="{{ route('blog.index') }}" class="hover:text-stone-900 transition">خبرنامه</a>
                <a href="{{ route('orders.track') }}" class="hover:text-stone-900 transition">پیگیری سفارش</a>
            </div>

            {{-- Right side icons & mobile toggle --}}
            <div class="flex items-center gap-3">
                {{-- Search icon (opens search bar) --}}
                <button @click="searchOpen = !searchOpen" class="p-2 rounded-xl hover:bg-stone-100 transition" aria-label="جستجو">
                    <svg class="w-5 h-5 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>

                {{-- Cart --}}
                <a href="{{ route('cart.index') }}" class="relative p-2 rounded-xl hover:bg-stone-100 transition" aria-label="سبد خرید">
                    <svg class="w-5 h-5 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    <span
                        id="cart-badge"
                        class="absolute -top-1 -right-1 bg-stone-800 text-white text-[10px] min-w-5 h-5 px-1 flex items-center justify-center rounded-full {{ ($cartCount ?? 0) < 1 ? 'hidden' : '' }}"
                    >
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>

                {{-- Mobile menu button --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-xl hover:bg-stone-100 transition">
                    <svg class="w-5 h-5 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Search bar (toggleable) --}}
        <div x-show="searchOpen" x-transition class="border-t border-stone-200 bg-white py-3 px-4">
            <form action="{{ route('search') }}" method="GET" class="max-w-2xl mx-auto flex gap-2">
                <input type="search" name="q" placeholder="جستجو در فروشگاه ..." class="flex-1 border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-stone-400">
                <button type="submit" class="bg-stone-900 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-stone-800 transition">جستجو</button>
            </form>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenuOpen" x-transition class="lg:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-3">
            <a href="{{ route('categories.index') }}" class="block py-2 text-sm font-medium text-stone-700 hover:text-stone-900">دسته‌بندی‌ها</a>
            <a href="{{ route('blog.index') }}" class="block py-2 text-sm font-medium text-stone-700 hover:text-stone-900">خبرنامه</a>
            <a href="{{ route('orders.track') }}" class="block py-2 text-sm font-medium text-stone-700 hover:text-stone-900">پیگیری سفارش</a>
        </div>
    </nav>

   {{-- Flash Messages with Sticky Position & Animation --}}
<div x-data="{
    success: {{ session()->has('success') ? 'true' : 'false' }},
    error: {{ session()->has('error') ? 'true' : 'false' }}
}" 
x-init="setTimeout(() => { success = false; error = false; }, 5000)"
class="sticky top-0 z-50 max-w-7xl mx-auto px-4 pt-4 space-y-2">

    {{-- Success Message --}}
    @if(session()->has('success'))
        <div x-show="success"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-4"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-4"
             class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 flex items-center gap-3 shadow-md">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-sm flex-1">{{ session('success') }}</span>
            <button @click="success = false" class="ml-auto text-emerald-600 hover:text-emerald-800">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session()->has('error'))
        <div x-show="error"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-4"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-4"
             class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 flex items-center gap-3 shadow-md">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span class="text-sm flex-1">{{ session('error') }}</span>
            <button @click="error = false" class="ml-auto text-rose-600 hover:text-rose-800">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif
</div>

    {{-- Main Content --}}
    <main class="min-h-[60vh]">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-stone-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
                {{-- About --}}
                <div>
                    <h4 class="font-bold text-stone-800 mb-4">درباره ما</h4>
                    <p class="text-stone-500 leading-relaxed">
                        جی پرایم فروشگاهی معتبر با هدف ارائه بهترین محصولات و خدمات به مشتریان گرامی.
                    </p>
                </div>
                {{-- Quick Links --}}
                <div>
                    <h4 class="font-bold text-stone-800 mb-4">لینک‌های مفید</h4>
                    <ul class="space-y-2 text-stone-500">
                        <li><a href="{{ route('categories.index') }}" class="hover:text-stone-800 transition">دسته‌بندی‌ها</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-stone-800 transition">خبرنامه</a></li>
                        <li><a href="{{ route('orders.track') }}" class="hover:text-stone-800 transition">پیگیری سفارش</a></li>
                    </ul>
                </div>
                {{-- Legal --}}
                <div>
                    <h4 class="font-bold text-stone-800 mb-4">قوانین</h4>
                    <ul class="space-y-2 text-stone-500">
                        <li><a href="{{-- route('terms') --}}" class="hover:text-stone-800 transition">شرایط استفاده</a></li>
                        <li><a href="{{-- route('privacy') --}}" class="hover:text-stone-800 transition">حریم خصوصی</a></li>
                    </ul>
                </div>
                {{-- Contact & Social --}}
                <div>
                    <h4 class="font-bold text-stone-800 mb-4">تماس و پشتیبانی</h4>
                    <ul class="space-y-2 text-stone-500">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>09107862283</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:support@gprime.ir" class="hover:text-stone-800 transition">support@gprime.ir</a>
                        </li>
                    </ul>
                    <div class="flex items-center gap-3 mt-4">
                        <a href="#" class="w-8 h-8 rounded-lg bg-stone-100 flex items-center justify-center hover:bg-stone-200 transition">
                            <svg class="w-4 h-4 text-stone-600" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-stone-100 flex items-center justify-center hover:bg-stone-200 transition">
                            <svg class="w-4 h-4 text-stone-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-stone-100 flex items-center justify-center hover:bg-stone-200 transition">
                            <svg class="w-4 h-4 text-stone-600" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div>
                <a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=770939&Code=FSc8Rf0WLIjhIxQUHaUjqZtswokabRgw'><img referrerpolicy='origin' src='https://trustseal.enamad.ir/logo.aspx?id=770939&Code=FSc8Rf0WLIjhIxQUHaUjqZtswokabRgw' alt='' style='cursor:pointer' code='FSc8Rf0WLIjhIxQUHaUjqZtswokabRgw'></a>
                
            </div>
            <div class="mt-8 pt-6 border-t border-stone-100 text-center text-xs text-stone-400">
                © ۱۴۰۴ جی پرایم. تمامی حقوق محفوظ است.
            </div>
        </div>
    </footer>

</body>
</html>
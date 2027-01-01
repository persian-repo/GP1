<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'پنل مدیریت')</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')   {{-- Alpine از اینجا میاد --}}
</head>
<body class="bg-gray-50 text-gray-800" x-data="{ sidebarOpen: false }">

    <div class="flex min-h-screen">
        {{-- Overlay موبایل --}}
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-black/50 z-40 lg:hidden" @click="sidebarOpen = false"></div>

        {{-- سایدبار --}}
        @include('admin.partials.sidebar')

        {{-- محتوای اصلی --}}
        <div class="flex-1 flex flex-col w-full lg:me-64">
            {{-- نوار بالا --}}
            <header class="bg-white shadow-sm border-b px-4 lg:px-6 py-3 flex items-center justify-between sticky top-0 z-30">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-md text-gray-600 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="hidden lg:block font-bold text-lg">@yield('page_title', 'پیشخوان')</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="text-sm text-red-600 hover:text-red-800 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        خروج
                    </button>
                </form>
            </header>

            {{-- محتوا --}}
            <main class="flex-1 p-4 lg:p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
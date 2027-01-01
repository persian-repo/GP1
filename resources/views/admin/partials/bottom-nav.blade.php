<nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t shadow-[0_-2px_10px_rgba(0,0,0,0.04)] safe-bottom">
    <div class="grid grid-cols-5 h-16">

        <a href="{{ route('admin.dashboard') }}"
           class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium
                  {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-gray-500' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            پیشخوان
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium
                  {{ request()->routeIs('admin.products.*') ? 'text-indigo-600' : 'text-gray-500' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            محصولات
        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium
                  {{ request()->routeIs('admin.orders.*') ? 'text-indigo-600' : 'text-gray-500' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            سفارش‌ها
        </a>

        <a href="{{ route('admin.posts.index') }}"
           class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium
                  {{ request()->routeIs('admin.posts.*') ? 'text-indigo-600' : 'text-gray-500' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            نوشته‌ها
        </a>

        <button type="button"
                @click="sidebarOpen = true"
                class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium text-gray-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            بیشتر
        </button>

    </div>
</nav>
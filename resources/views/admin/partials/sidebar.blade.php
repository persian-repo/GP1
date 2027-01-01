<aside
    x-cloak
    :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full'"
    class="fixed top-0 right-0 z-50 h-full w-72 max-w-[85vw] bg-white shadow-xl
           transform transition-transform duration-300 ease-in-out
           lg:translate-x-0 lg:static lg:z-auto lg:shadow-none lg:w-64 lg:max-w-none lg:border-l">

    <div class="flex items-center justify-between px-4 py-5 border-b safe-top">
        <span class="text-lg font-bold text-indigo-600">پنل مدیریت</span>
        <button type="button"
                @click="sidebarOpen = false"
                class="lg:hidden p-2 -me-1 rounded-lg text-gray-500 hover:bg-gray-100 active:bg-gray-200"
                aria-label="بستن منو">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <nav class="mt-4 px-3 space-y-1 overflow-y-auto h-[calc(100%-5rem)] pb-6">
        <x-admin.sidebar-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
            پیشخوان
        </x-admin.sidebar-link>

        <x-admin.sidebar-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
            محصولات
        </x-admin.sidebar-link>

        <x-admin.sidebar-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
            دسته‌ها
        </x-admin.sidebar-link>

        <x-admin.sidebar-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
            سفارش‌ها
        </x-admin.sidebar-link>

        <x-admin.sidebar-link :href="route('admin.tickets.index')" :active="request()->routeIs('admin.tickets.*')">
            تیکت ها
        </x-admin.sidebar-link>


        <x-admin.sidebar-link :href="route('admin.posts.index')" :active="request()->routeIs('admin.posts.*')">
            نوشته‌ها
        </x-admin.sidebar-link>

        <x-admin.sidebar-link :href="route('admin.comments.index')" :active="request()->routeIs('admin.comments.*')">
            نظرات
        </x-admin.sidebar-link>

        <x-admin.sidebar-link :href="route('admin.customers.index')" :active="request()->routeIs('admin.customers.*')">
            مشتریان
        </x-admin.sidebar-link>

        <x-admin.sidebar-link :href="route('admin.home-page-sections.index')" :active="request()->routeIs('admin.home-page-sections.*')">
            سکشن‌های صفحه اصلی
        </x-admin.sidebar-link>

        @if(Route::has('admin.roles.index'))
            <x-admin.sidebar-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                نقش‌ها
            </x-admin.sidebar-link>
        @endif

        @if(Route::has('admin.users.index'))
            <x-admin.sidebar-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                کاربران
            </x-admin.sidebar-link>
        @endif

        <x-admin.sidebar-link :href="route('admin.settings.index')"
                      :active="request()->routeIs('admin.settings.*')">
          تنظیمات     
        </x-admin.sidebar-link>
    </nav>
</aside>
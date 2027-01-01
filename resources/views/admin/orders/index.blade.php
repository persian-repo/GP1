@extends('admin.layouts.app')

@section('title', 'مدیریت سفارش‌ها')
@section('page_title', 'سفارش‌ها')

@section('content')
<div class="space-y-6">

    {{-- آمار سریع --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- کل سفارشات --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">کل سفارش‌ها</p>
                <p class="text-2xl font-bold text-gray-800">{{ $orders->total() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
        {{-- در انتظار پرداخت --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">در انتظار پرداخت</p>
                <p class="text-2xl font-bold text-amber-600">{{ $orders->where('payment_status', 'pending')->count() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        {{-- در حال پردازش --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">در حال پردازش</p>
                <p class="text-2xl font-bold text-blue-600">{{ $orders->where('status', 'processing')->count() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
        </div>
        {{-- تکمیل شده --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">تکمیل شده</p>
                <p class="text-2xl font-bold text-emerald-600">{{ $orders->where('status', 'completed')->count() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    {{-- فیلترها --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 lg:p-6" x-data="{ filtersOpen: false }">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            {{-- جستجو --}}
            <form method="GET" class="flex flex-1 gap-2">
                <div class="relative flex-1">
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجوی کد پیگیری، نام یا ایمیل مشتری..."
                           class="w-full pl-4 pr-10 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2.5 rounded-xl text-sm transition-colors">جستجو</button>
            </form>
            <button @click="filtersOpen = !filtersOpen" class="sm:hidden flex items-center gap-2 text-sm text-gray-600 border border-gray-200 px-4 py-2.5 rounded-xl hover:bg-gray-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                فیلترها
            </button>
        </div>

        {{-- پنل فیلترها --}}
        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" :class="filtersOpen ? '' : 'hidden sm:grid'">
            {{-- وضعیت سفارش --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">وضعیت سفارش</label>
                <select name="status" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    <option value="pending" @selected(request('status') === 'pending')>در انتظار</option>
                    <option value="processing" @selected(request('status') === 'processing')>در حال پردازش</option>
                    <option value="shipped" @selected(request('status') === 'shipped')>ارسال شده</option>
                    <option value="completed" @selected(request('status') === 'completed')>تکمیل شده</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>لغو شده</option>
                </select>
            </div>
            {{-- وضعیت پرداخت --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">وضعیت پرداخت</label>
                <select name="payment_status" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    <option value="pending" @selected(request('payment_status') === 'pending')>در انتظار</option>
                    <option value="paid" @selected(request('payment_status') === 'paid')>پرداخت شده</option>
                    <option value="failed" @selected(request('payment_status') === 'failed')>ناموفق</option>
                </select>
            </div>
            {{-- روش پرداخت --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">روش پرداخت</label>
                <select name="payment_method" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    <option value="online" @selected(request('payment_method') === 'online')>آنلاین</option>
                    <option value="card" @selected(request('payment_method') === 'card')>کارت به کارت</option>
                    <option value="cash" @selected(request('payment_method') === 'cash')>پرداخت در محل</option>
                </select>
            </div>
            {{-- انبار --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">انبار</label>
                <select name="warehouse" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    {{-- لیست انبارها باید از کنترلر یا view composer پاس داده شود --}}
                    @if(isset($warehouses))
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected(request('warehouse') == $warehouse->id)>{{ $warehouse->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
        {{-- فرم مخفی برای submit سلکت‌ها --}}
        <form id="filterForm" method="GET" class="hidden"></form>
    </div>

    {{-- جدول سفارش‌ها --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 font-medium">
                    <tr>
                        <th class="px-4 py-3 text-start">کد پیگیری</th>
                        <th class="px-4 py-3 text-start">مشتری</th>
                        <th class="px-4 py-3 text-start">مبلغ</th>
                        <th class="px-4 py-3 text-center">وضعیت</th>
                        <th class="px-4 py-3 text-center">پرداخت</th>
                        <th class="px-4 py-3 text-start">تاریخ</th>
                        <th class="px-4 py-3 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        {{-- کد پیگیری --}}
                        <td class="px-4 py-3">
                            <span class="font-mono text-xs text-gray-800">{{ $order->tracking_code ?? $order->id }}</span>
                        </td>
                        {{-- مشتری --}}
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $order->customer?->user?->name ?? '—' }}</div>
                            <div class="text-xs text-gray-400">{{ $order->customer?->user?->email ?? '' }}</div>
                        </td>
                        {{-- مبلغ --}}
                        <td class="px-4 py-3 font-medium text-gray-700">{{ number_format($order->total_amount ?? 0) }} ت</td>
                        {{-- وضعیت سفارش --}}
                        <td class="px-4 py-3 text-center">
                            @php
                                $statusColor = match($order->status) {
                                    'pending' => 'bg-gray-100 text-gray-600',
                                    'processing' => 'bg-blue-50 text-blue-700',
                                    'shipped' => 'bg-indigo-50 text-indigo-700',
                                    'completed' => 'bg-emerald-50 text-emerald-700',
                                    'cancelled' => 'bg-rose-50 text-rose-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                                $statusLabel = match($order->status) {
                                    'pending' => 'در انتظار',
                                    'processing' => 'در حال پردازش',
                                    'shipped' => 'ارسال شده',
                                    'completed' => 'تکمیل شده',
                                    'cancelled' => 'لغو شده',
                                    default => $order->status,
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $statusColor }}">{{ $statusLabel }}</span>
                        </td>
                        {{-- وضعیت پرداخت --}}
                        <td class="px-4 py-3 text-center">
                            @php
                                $paymentColor = match($order->payment_status) {
                                    'paid' => 'bg-emerald-50 text-emerald-700',
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'failed' => 'bg-rose-50 text-rose-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                                $paymentLabel = match($order->payment_status) {
                                    'paid' => 'پرداخت شده',
                                    'pending' => 'در انتظار',
                                    'failed' => 'ناموفق',
                                    default => $order->payment_status,
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $paymentColor }}">{{ $paymentLabel }}</span>
                        </td>
                        {{-- تاریخ --}}
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $order->created_at }}</td>
                        {{-- عملیات --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                {{-- مشاهده --}}
                                <a href="{{ route('admin.orders.show', $order) }}" class="p-2 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="مشاهده">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                {{-- ویرایش --}}
                                <a href="{{ route('admin.orders.edit', $order) }}" class="p-2 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="ویرایش">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                {{-- تکمیل --}}
                                @if($order->status !== 'completed' && $order->status !== 'cancelled')
                                <form method="POST" action="{{ route('admin.orders.complete', $order) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="تکمیل">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                                @endif
                                {{-- لغو --}}
                                @if($order->status !== 'cancelled')
                                <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" onsubmit="return confirm('آیا از لغو این سفارش مطمئن هستید؟')" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="لغو">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-gray-400">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <span>هیچ سفارشی یافت نشد.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- صفحه‌بندی --}}
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
@extends('admin.layouts.app')

@section('title', 'پیشخوان')
@section('page_title', 'پیشخوان')

@section('content')
<div class="space-y-5 sm:space-y-8">

    {{-- ══════════ کارت‌های آماری ══════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">

        {{-- محصولات فعال --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-gray-100">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-400 mb-1 truncate">محصولات فعال</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $activeProducts }}</p>
                    <p class="text-[10px] sm:text-xs text-gray-400 mt-1 sm:mt-2">از {{ $totalProducts }} محصول</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>

        {{-- سفارش‌های امروز --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-gray-100">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-400 mb-1 truncate">سفارش‌های امروز</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $todayOrders }}</p>
                    <p class="text-[10px] sm:text-xs text-amber-500 mt-1 sm:mt-2">{{ $pendingPaymentOrders }} در انتظار پرداخت</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
        </div>

        {{-- نظرات جدید --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-gray-100">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-400 mb-1 truncate">نظرات جدید</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $newComments }}</p>
                    <p class="text-[10px] sm:text-xs text-indigo-500 mt-1 sm:mt-2">{{ $unapprovedComments }} تأیید نشده</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
            </div>
        </div>

        {{-- درآمد امروز --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-gray-100">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-400 mb-1 truncate">درآمد امروز</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-800">
                        {{ number_format($todayRevenue) }}
                    </p>
                    <p class="text-[10px] sm:text-xs mt-1 sm:mt-2
                        @if($revenueChange === null) text-gray-400
                        @elseif($revenueChange >= 0) text-emerald-500
                        @else text-rose-500 @endif">
                        @if($revenueChange === null)
                            بدون داده دیروز
                        @elseif($revenueChange >= 0)
                            +{{ $revenueChange }}٪ نسبت به دیروز
                        @else
                            {{ $revenueChange }}٪ نسبت به دیروز
                        @endif
                    </p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════ دسترسی سریع ══════════ --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-gray-100">
        <h3 class="font-semibold text-gray-700 mb-4">دسترسی سریع</h3>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">

            <a href="{{ route('admin.products.create') }}" class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-emerald-50 transition text-center">
                <span class="w-11 h-11 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </span>
                <span class="text-xs font-medium text-gray-700 leading-tight">محصول جدید</span>
            </a>

            <a href="{{ route('admin.orders.index') }}" class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-amber-50 transition text-center">
                <span class="w-11 h-11 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5z"/></svg>
                </span>
                <span class="text-xs font-medium text-gray-700 leading-tight">سفارشات</span>
            </a>

            <a href="{{ route('admin.posts.create') }}" class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-indigo-50 transition text-center">
                <span class="w-11 h-11 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </span>
                <span class="text-xs font-medium text-gray-700 leading-tight">نوشته جدید</span>
            </a>

            <a href="{{ route('admin.post-categories.create') }}" class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-indigo-50 transition text-center">
                <span class="w-11 h-11 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                </span>
                <span class="text-xs font-medium text-gray-700 leading-tight">دسته نوشته</span>
            </a>

            <a href="{{ route('admin.comments.index') }}" class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-rose-50 transition text-center">
                <span class="w-11 h-11 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                </span>
                <span class="text-xs font-medium text-gray-700 leading-tight">نظرات</span>
            </a>

        </div>
    </div>

    {{-- ══════════ آخرین سفارش‌ها ══════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-700">آخرین سفارش‌ها</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-indigo-600 hover:text-indigo-800">مشاهده همه</a>
        </div>

        @if($recentOrders->isEmpty())
            <div class="p-8 text-center text-gray-400 text-sm">
                هنوز سفارشی ثبت نشده است.
            </div>
        @else

            {{-- ─── موبایل: کارت ─── --}}
            <div class="divide-y sm:hidden">
                @foreach($recentOrders as $order)
                    @php
                        $statusMap = [
                            'pending'   => ['label' => 'در انتظار', 'class' => 'bg-amber-100 text-amber-700'],
                            'completed' => ['label' => 'تکمیل شده', 'class' => 'bg-emerald-100 text-emerald-700'],
                            'cancelled' => ['label' => 'لغو شده',   'class' => 'bg-rose-100 text-rose-700'],
                        ];
                        $badge = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-gray-100 text-gray-700'];
                    @endphp
                    <a href="{{ route('admin.orders.show', $order) }}" class="block p-4 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-medium text-gray-800 text-sm">
                                {{ $order->tracking_code ? '#'.$order->tracking_code : '#'.$order->id }}
                            </span>
                            <span class="px-2 py-0.5 text-[10px] rounded-full {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500 truncate">
                                {{ $order->customer?->user?->name ?? '—' }}
                            </span>
                            <span class="font-semibold text-gray-700">
                                {{ number_format($order->total_amount) }} ت
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- ─── دسکتاپ: جدول ─── --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-6 py-3 text-start font-medium">شماره سفارش</th>
                            <th class="px-6 py-3 text-start font-medium">مشتری</th>
                            <th class="px-6 py-3 text-start font-medium">مبلغ</th>
                            <th class="px-6 py-3 text-start font-medium">وضعیت</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($recentOrders as $order)
                            @php
                                $statusMap = [
                                    'pending'   => ['label' => 'در انتظار', 'class' => 'bg-amber-100 text-amber-700'],
                                    'completed' => ['label' => 'تکمیل شده', 'class' => 'bg-emerald-100 text-emerald-700'],
                                    'cancelled' => ['label' => 'لغو شده',   'class' => 'bg-rose-100 text-rose-700'],
                                ];
                                $badge = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-gray-100 text-gray-700'];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-800">
                                        {{ $order->tracking_code ? '#'.$order->tracking_code : '#'.$order->id }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $order->customer?->user?->name ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ number_format($order->total_amount) }} تومان
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </div>

</div>
@endsection
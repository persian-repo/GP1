@extends('admin.layouts.app')

@section('title', 'جزئیات سفارش #' . $order->id)
@section('page_title', 'جزئیات سفارش')

@section('content')

@if($hasLocation)
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endif

<div class="max-w-6xl mx-auto space-y-6">

    {{-- هدر + دکمه‌ها --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition-colors mb-2">
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                بازگشت به لیست سفارش‌ها
            </a>
            <h1 class="text-2xl font-bold text-gray-800">سفارش #{{ $order->tracking_code ?? $order->id }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.orders.edit', $order) }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                ویرایش
            </a>

            @if($order->payment_status !== 'paid')
            <form method="POST" action="{{ route('admin.orders.mark-paid', $order) }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-emerald-50 text-emerald-700 rounded-xl text-sm hover:bg-emerald-100 transition-colors">پرداخت شده</button>
            </form>
            @else
            <form method="POST" action="{{ route('admin.orders.mark-pending', $order) }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-amber-50 text-amber-700 rounded-xl text-sm hover:bg-amber-100 transition-colors">در انتظار پرداخت</button>
            </form>
            @endif

            @if(!in_array($order->status, ['completed', 'cancelled']))
            <form method="POST" action="{{ route('admin.orders.complete', $order) }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-sm hover:bg-emerald-700 transition-colors">تکمیل سفارش</button>
            </form>
            @endif

            @if($order->status !== 'cancelled')
            <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" onsubmit="return confirm('آیا از لغو سفارش مطمئن هستید؟')" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-rose-50 text-rose-700 rounded-xl text-sm hover:bg-rose-100 transition-colors">لغو سفارش</button>
            </form>
            @endif

            @if($order->status === 'cancelled')
            <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('آیا از حذف سفارش مطمئن هستید؟')" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-rose-600 text-white rounded-xl text-sm hover:bg-rose-700 transition-colors">حذف</button>
            </form>
            @endif
        </div>
    </div>

    {{-- سه ستون اطلاعات --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- اطلاعات مشتری --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                اطلاعات مشتری
            </h3>
            <div class="space-y-2 text-sm">
                <div><span class="text-gray-500">نام: </span><span class="font-medium">{{ $order->customer?->user?->name ?? '—' }}</span></div>
                <div><span class="text-gray-500">ایمیل: </span><span class="font-medium">{{ $order->customer?->user?->email ?? '—' }}</span></div>
                <div><span class="text-gray-500">تلفن: </span><span class="font-medium">{{ $order->shipping_phone ?? $order->customer?->phone ?? '—' }}</span></div>
                <div><span class="text-gray-500">کد ملی: </span><span class="font-medium">{{ $order->customer?->national_code ?? '—' }}</span></div>
            </div>
        </div>

        {{-- وضعیت سفارش --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                وضعیت
            </h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">وضعیت سفارش:</span>
                    @php
                        $statusColor = match($order->status) {
                            'pending'    => 'bg-gray-100 text-gray-700',
                            'processing' => 'bg-blue-50 text-blue-700',
                            'shipped'    => 'bg-indigo-50 text-indigo-700',
                            'completed'  => 'bg-emerald-50 text-emerald-700',
                            'cancelled'  => 'bg-rose-50 text-rose-700',
                            default      => 'bg-gray-100 text-gray-700',
                        };
                        $statusLabel = match($order->status) {
                            'pending'    => 'در انتظار',
                            'processing' => 'در حال پردازش',
                            'shipped'    => 'ارسال شده',
                            'completed'  => 'تکمیل شده',
                            'cancelled'  => 'لغو شده',
                            default      => $order->status,
                        };
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">{{ $statusLabel }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">پرداخت:</span>
                    @php
                        $paymentColor = match($order->payment_status) {
                            'paid'    => 'bg-emerald-50 text-emerald-700',
                            'pending' => 'bg-amber-50 text-amber-700',
                            'failed'  => 'bg-rose-50 text-rose-700',
                            default   => 'bg-gray-100 text-gray-700',
                        };
                        $paymentLabel = match($order->payment_status) {
                            'paid'    => 'پرداخت شده',
                            'pending' => 'در انتظار',
                            'failed'  => 'ناموفق',
                            default   => $order->payment_status,
                        };
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $paymentColor }}">{{ $paymentLabel }}</span>
                </div>
                <div><span class="text-gray-500">روش پرداخت: </span><span class="font-medium">{{ $order->payment_method ?? '—' }}</span></div>
                <div><span class="text-gray-500">تاریخ ثبت: </span><span class="font-medium">{{ $order->created_at?->format('Y/m/d H:i') ?? '—' }}</span></div>
                <div><span class="text-gray-500">تحویل تخمینی: </span><span class="font-medium">{{ $order->estimated_delivery_date?->format('Y/m/d') ?? '—' }}</span></div>
                <div><span class="text-gray-500">تحویل واقعی: </span><span class="font-medium">{{ $order->actual_delivery_date?->format('Y/m/d') ?? '—' }}</span></div>
            </div>
        </div>

        {{-- آدرس ارسال --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                آدرس ارسال
            </h3>
            <div class="space-y-1 text-sm">
                <div class="font-medium">{{ $order->shipping_recipient_name }}</div>
                <div>{{ $order->shipping_address_line1 }}</div>
                @if($order->shipping_address_line2)
                    <div>{{ $order->shipping_address_line2 }}</div>
                @endif

                @php
                    $cityState = trim(implode(', ', array_filter([
                        $order->shipping_city,
                        $order->shipping_state,
                    ])));
                @endphp

                @if($cityState || $order->shipping_postal_code)
                    <div>
                        @if($cityState){{ $cityState }}@endif
                        @if($cityState && $order->shipping_postal_code) — @endif
                        @if($order->shipping_postal_code)کد پستی: {{ $order->shipping_postal_code }}@endif
                    </div>
                @endif

                <div>{{ $order->shipping_country }}</div>

                @if($hasLocation)
                    <div class="pt-2 mt-2 border-t border-gray-100">
                        <a href="#map-section" class="inline-flex items-center gap-1 text-xs text-indigo-600 hover:text-indigo-800">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            موقعیت روی نقشه ثبت شده است
                        </a>
                    </div>
                @endif

                @if($order->warehouse)
                    <div class="mt-2 pt-2 border-t border-gray-100">
                        <span class="text-gray-500">انبار: </span><span class="font-medium">{{ $order->warehouse->name }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- موقعیت روی نقشه --}}
    <div id="map-section" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                موقعیت تحویل روی نقشه
            </h3>
            @if($hasLocation)
                <div class="flex flex-wrap gap-2">
                    <a href="https://www.openstreetmap.org/?mlat={{ $order->shipping_latitude }}&mlon={{ $order->shipping_longitude }}#map=17/{{ $order->shipping_latitude }}/{{ $order->shipping_longitude }}"
                       target="_blank" rel="noopener"
                       class="text-xs px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 transition-colors">
                        OpenStreetMap ↗
                    </a>
                    <a href="https://www.google.com/maps?q={{ $order->shipping_latitude }},{{ $order->shipping_longitude }}"
                       target="_blank" rel="noopener"
                       class="text-xs px-3 py-1.5 bg-rose-50 text-rose-700 rounded-lg hover:bg-rose-100 transition-colors">
                        Google Maps ↗
                    </a>
                </div>
            @endif
        </div>

        @if($hasLocation)
            <div class="grid lg:grid-cols-3 gap-0">
                <div id="admin-order-map" class="lg:col-span-2 h-[340px] bg-gray-50"></div>

                <div class="p-6 space-y-4 text-sm border-t lg:border-t-0 lg:border-r border-gray-100">
                    <div>
                        <div class="text-gray-500 text-xs mb-1">عرض جغرافیایی (Latitude)</div>
                        <div class="font-mono font-semibold text-base" dir="ltr">{{ $order->shipping_latitude }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 text-xs mb-1">طول جغرافیایی (Longitude)</div>
                        <div class="font-mono font-semibold text-base" dir="ltr">{{ $order->shipping_longitude }}</div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <a href="https://www.google.com/maps?q={{ $order->shipping_latitude }},{{ $order->shipping_longitude }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            مسیریابی در Google Maps
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>

                    <div class="pt-4 border-t border-gray-100 text-xs text-gray-500 leading-relaxed">
                        این موقعیت توسط مشتری هنگام تسویه حساب روی نقشه انتخاب شده است. برای دیدن جزئیات بیشتر، روی لینک‌های بالا کلیک کنید.
                    </div>
                </div>
            </div>
        @else
            <div class="p-10 text-center text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm">کاربر موقعیت را روی نقشه انتخاب نکرده است.</p>
                <p class="text-xs mt-1 text-gray-400">آدرس متنی در کارت «آدرس ارسال» قابل مشاهده است.</p>
            </div>
        @endif
    </div>

    {{-- اقلام سفارش --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold text-gray-800">اقلام سفارش</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-3 text-start">محصول</th>
                        <th class="px-6 py-3 text-center">قیمت واحد</th>
                        <th class="px-6 py-3 text-center">تعداد</th>
                        <th class="px-6 py-3 text-center">جمع</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($order->items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($item->product && $item->product->thumbnail)
                                    <img src="{{ asset('storage/products/' . $item->product->thumbnail) }}" alt="{{ $item->product->title }}" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-medium">{{ $item->product?->title ?? 'محصول حذف شده' }}</div>
                                    <div class="text-xs text-gray-400">{{ $item->product?->sku ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">{{ number_format($item->unit_price ?? 0) }} ت</td>
                        <td class="px-6 py-4 text-center">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-center font-medium">{{ number_format(($item->unit_price ?? 0) * $item->quantity) }} ت</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-400">هیچ آیتمی در این سفارش وجود ندارد.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($order->items->isNotEmpty())
        <div class="px-6 py-4 border-t bg-gray-50/50 flex justify-end">
            <div class="text-lg font-bold text-gray-800">
                جمع کل: {{ number_format($order->total_amount ?? $order->items->sum(fn($i) => $i->unit_price * $i->quantity)) }} تومان
            </div>
        </div>
        @endif
    </div>

</div>

@if($hasLocation)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    var mapEl = document.getElementById('admin-order-map');
    if (!mapEl) return;

    var lat = {{ (float) $order->shipping_latitude }};
    var lng = {{ (float) $order->shipping_longitude }};

    var map = L.map('admin-order-map', {
        center: [lat, lng],
        zoom: 16,
        zoomControl: true,
        scrollWheelZoom: false,   // جلوگیری از زوم ناخواسته هنگام اسکرول صفحه
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap',
    }).addTo(map);

    L.marker([lat, lng], {
        title: 'موقعیت تحویل',
    }).addTo(map).bindPopup('موقعیت انتخاب‌شده توسط مشتری');

    setTimeout(function () { map.invalidateSize(); }, 200);
})();
</script>
@endif

@endsection
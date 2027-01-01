@extends('admin.layouts.app')

@section('title', 'ویرایش سفارش #' . $order->id)
@section('page_title', 'ویرایش سفارش')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- هشدار برای سفارش‌های تکمیل/لغو شده --}}
    @if(in_array($order->status, ['completed', 'cancelled']))
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-amber-800 text-sm flex items-center gap-3">
            <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>این سفارش <strong>{{ $order->status === 'completed' ? 'تکمیل' : 'لغو' }}</strong> شده است. تغییر اطلاعات آن فقط با تأیید نهایی انجام شود.</span>
        </div>
    @endif

    {{-- هدر + دکمه بازگشت --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition-colors mb-2">
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                بازگشت به جزئیات سفارش
            </a>
            <h1 class="text-2xl font-bold text-gray-800">ویرایش سفارش #{{ $order->tracking_code ?? $order->id }}</h1>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.orders.update', $order) }}" x-data="{ confirmed: false }" @submit.prevent="if(!confirmed) { alert('لطفاً تیک تأیید تغییرات را فعال کنید.'); return false; } if(!confirm('آیا از ذخیرهٔ این تغییرات کاملاً مطمئن هستید؟')) return false; $el.submit()">
        @csrf
        @method('PUT')

        {{-- کارت‌های ویرایش --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- وضعیت و پرداخت --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    وضعیت و پرداخت
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">وضعیت سفارش</label>
                        <select name="status" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="pending" @selected($order->status === 'pending')>در انتظار</option>
                            <option value="processing" @selected($order->status === 'processing')>در حال پردازش</option>
                            <option value="shipped" @selected($order->status === 'shipped')>ارسال شده</option>
                            <option value="completed" @selected($order->status === 'completed')>تکمیل شده</option>
                            <option value="cancelled" @selected($order->status === 'cancelled')>لغو شده</option>
                        </select>
                        @error('status')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">وضعیت پرداخت</label>
                        <select name="payment_status" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="pending" @selected($order->payment_status === 'pending')>در انتظار</option>
                            <option value="paid" @selected($order->payment_status === 'paid')>پرداخت شده</option>
                            <option value="failed" @selected($order->payment_status === 'failed')>ناموفق</option>
                        </select>
                        @error('payment_status')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">روش پرداخت</label>
                        <select name="payment_method" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="">— انتخاب —</option>
                            <option value="online" @selected($order->payment_method === 'online')>آنلاین</option>
                            <option value="card" @selected($order->payment_method === 'card')>کارت به کارت</option>
                            <option value="cash" @selected($order->payment_method === 'cash')>پرداخت در محل</option>
                        </select>
                        @error('payment_method')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- انبار و تاریخ‌ها --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    انبار و تاریخ‌های تحویل
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">انبار</label>
                        <select name="warehouse_id" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="">— انتخاب —</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" @selected($order->warehouse_id == $warehouse->id)>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                        @error('warehouse_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">تاریخ تحویل تخمینی</label>
                        <input type="date" name="estimated_delivery_date" value="{{ old('estimated_delivery_date', $order->estimated_delivery_date?->format('Y-m-d')) }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        @error('estimated_delivery_date')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">تاریخ تحویل واقعی</label>
                        <input type="date" name="actual_delivery_date" value="{{ old('actual_delivery_date', $order->actual_delivery_date?->format('Y-m-d')) }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        @error('actual_delivery_date')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- آدرس ارسال --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mt-6">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                آدرس ارسال
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">نام گیرنده</label>
                    <input type="text" name="shipping_recipient_name" value="{{ old('shipping_recipient_name', $order->shipping_recipient_name) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('shipping_recipient_name')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">تلفن</label>
                    <input type="text" name="shipping_phone" value="{{ old('shipping_phone', $order->shipping_phone) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('shipping_phone')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-600 mb-1">آدرس (خط ۱)</label>
                    <input type="text" name="shipping_address_line1" value="{{ old('shipping_address_line1', $order->shipping_address_line1) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('shipping_address_line1')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-600 mb-1">آدرس (خط ۲) <span class="text-gray-400 text-xs">اختیاری</span></label>
                    <input type="text" name="shipping_address_line2" value="{{ old('shipping_address_line2', $order->shipping_address_line2) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">شهر</label>
                    <input type="text" name="shipping_city" value="{{ old('shipping_city', $order->shipping_city) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('shipping_city')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">استان</label>
                    <input type="text" name="shipping_state" value="{{ old('shipping_state', $order->shipping_state) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">کد پستی</label>
                    <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code', $order->shipping_postal_code) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">کشور</label>
                    <input type="text" name="shipping_country" value="{{ old('shipping_country', $order->shipping_country) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('shipping_country')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- تأیید نهایی (لایه امنیتی) --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mt-6 flex items-start gap-3">
            <input type="checkbox" id="confirmChanges" x-model="confirmed" class="mt-1 w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            <label for="confirmChanges" class="text-sm text-gray-700">تأیید می‌کنم که تمام تغییرات فوق را <strong class="text-rose-600">آگاهانه و با مسئولیت خود</strong> اعمال می‌کنم.</label>
        </div>

        {{-- دکمه‌ها --}}
        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('admin.orders.show', $order) }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition-colors">انصراف</a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed" :disabled="!confirmed">ذخیره تغییرات</button>
        </div>
    </form>

    {{-- اقلام سفارش (فقط نمایش) --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-6">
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
@endsection
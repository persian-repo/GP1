@extends('admin.layouts.app')

@section('title', 'جزئیات کاربر')
@section('page_title', 'جزئیات کاربر')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-2xl bg-indigo-100 flex items-center justify-center text-2xl font-bold text-indigo-600">
                {{ substr($user->name ?? 'U', 0, 1) }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
            </div>
            <span class="mr-auto px-3 py-1 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                {{ $user->is_active ? 'فعال' : 'غیرفعال' }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">نقش‌ها</h4>
                <div class="flex flex-wrap gap-2">
                    @forelse($user->roles as $role)
                        <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-sm">{{ $role->name }}</span>
                    @empty
                        <span class="text-gray-400">بدون نقش</span>
                    @endforelse
                </div>
            </div>
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">مشتری</h4>
                @if($user->customer)
                    <p class="text-sm">تلفن: {{ $user->customer->phone ?? '—' }}</p>
                    <p class="text-sm">کد ملی: {{ $user->customer->national_code ?? '—' }}</p>
                @else
                    <span class="text-gray-400">پروفایل مشتری ندارد</span>
                @endif
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('admin.users.edit', $user) }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm hover:bg-indigo-700">ویرایش</a>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 border rounded-xl text-sm hover:bg-gray-50">بازگشت</a>
        </div>
    </div>

    {{-- آخرین سفارشات --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">آخرین سفارش‌ها</h3>
        @if($user->orders->isNotEmpty())
            <ul class="space-y-3">
                @foreach($user->orders as $order)
                    <li class="flex justify-between text-sm border-b pb-2">
                        <span>#{{ $order->tracking_code ?? $order->id }}</span>
                        <span>{{ number_format($order->total_amount ?? 0) }} تومان</span>
                        <span>{{ $order->created_at?->format('Y/m/d') }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-400 text-sm">سفارشی ثبت نشده است.</p>
        @endif
    </div>

    {{-- تیکت‌ها --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">آخرین تیکت‌ها</h3>
        @if($user->tickets->isNotEmpty())
            <ul class="space-y-3">
                @foreach($user->tickets as $ticket)
                    <li class="text-sm border-b pb-2">{{ $ticket->title ?? 'تیکت #' . $ticket->id }}</li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-400 text-sm">تیکتی ثبت نشده است.</p>
        @endif
    </div>
</div>
@endsection
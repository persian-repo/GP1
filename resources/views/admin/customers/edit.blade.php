@extends('admin.layouts.app')

@section('title', 'ویرایش مشتری')
@section('page_title', 'ویرایش مشتری')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">

        {{-- هدر --}}
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800">ویرایش مشتری</h2>
        </div>

        <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
            @csrf
            @method('PUT')

            {{-- اطلاعات کاربر (فقط نمایش) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">نام کاربر</label>
                    <div class="px-4 py-2.5 border border-gray-100 rounded-xl bg-gray-50 text-sm text-gray-700">
                        {{ $customer->user?->name ?? '—' }}
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">ایمیل کاربر</label>
                    <div class="px-4 py-2.5 border border-gray-100 rounded-xl bg-gray-50 text-sm text-gray-700">
                        {{ $customer->user?->email ?? '—' }}
                    </div>
                </div>
            </div>

            <input type="hidden" name="user_id" value="{{ old('user_id', $customer->user_id) }}">

            {{-- اطلاعات مشتری (قابل ویرایش) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- تلفن --}}
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">تلفن</label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('phone')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- کد ملی --}}
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">کد ملی</label>
                    <input type="text" name="national_code" value="{{ old('national_code', $customer->national_code) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('national_code')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- وضعیت فعال --}}
                <div class="flex items-center gap-3 pt-5">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $customer->is_active))
                           class="w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm text-gray-600">مشتری فعال باشد</span>
                </div>
            </div>

            {{-- دکمه‌ها --}}
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.customers.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition-colors">انصراف</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition-colors">ذخیره تغییرات</button>
            </div>
        </form>
    </div>
</div>
@endsection
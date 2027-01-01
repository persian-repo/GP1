@extends('admin.layouts.app')

@section('title', 'ایجاد کاربر جدید')
@section('page_title', 'ایجاد کاربر')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800">کاربر جدید</h2>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">نام</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('name')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">ایمیل</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('email')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">رمز عبور</label>
                    <input type="password" name="password" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('password')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="w-4 h-4 rounded border-gray-300 text-indigo-600">
                    <span class="text-sm text-gray-600">فعال</span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">نقش‌ها</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach($roles as $role)
                            <label class="flex items-center gap-2 bg-gray-50 rounded-xl px-4 py-2 cursor-pointer hover:bg-gray-100">
                                <input type="checkbox" name="roles[]" value="{{ $role }}" @checked(in_array($role, old('roles', [])))
                                       class="w-4 h-4 rounded border-gray-300 text-indigo-600">
                                <span class="text-sm">{{ $role }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('roles')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm hover:bg-gray-50">انصراف</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium">ذخیره کاربر</button>
            </div>
        </form>
    </div>
</div>
@endsection
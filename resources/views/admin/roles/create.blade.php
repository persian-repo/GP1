@extends('admin.layouts.app')

@section('title', 'ایجاد نقش جدید')
@section('page_title', 'ایجاد نقش')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800">نقش جدید</h2>
        </div>

        <form method="POST" action="{{ route('admin.roles.store') }}">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">نام نقش</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-xl px-4 py-2.5 text-sm focus:ring-indigo-500">
                @error('name')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mt-6">
                <h3 class="text-sm font-medium text-gray-700 mb-3">دسترسی‌ها</h3>
                @foreach($permissions as $group => $perms)
                    <div class="mb-4">
                        <h4 class="text-xs text-gray-500 uppercase mb-2">{{ $group }}</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($perms as $perm)
                                <label class="flex items-center gap-1 bg-gray-50 rounded-lg px-3 py-1.5 text-sm cursor-pointer hover:bg-gray-100">
                                    <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" @checked(in_array($perm->name, old('permissions', [])))
                                           class="w-4 h-4 rounded border-gray-300 text-indigo-600">
                                    {{ $perm->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                @error('permissions')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.roles.index') }}" class="px-5 py-2.5 border rounded-xl text-sm hover:bg-gray-50">انصراف</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl text-sm">ذخیره نقش</button>
            </div>
        </form>
    </div>
</div>
@endsection
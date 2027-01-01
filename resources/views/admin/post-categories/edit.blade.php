@extends('admin.layouts.app')

@section('title', 'ویرایش دسته‌بندی')
@section('page_title', 'ویرایش دسته‌بندی')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800">ویرایش دسته‌بندی «{{ $postCategory->name }}»</h2>
        </div>

        <form method="POST" action="{{ route('admin.post-categories.update', $postCategory) }}">
            @csrf
            @method('PUT')

            {{-- نام --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">نام دسته‌بندی</label>
                <input type="text" name="name" value="{{ old('name', $postCategory->name) }}" required
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                @error('name')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- slug --}}
            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-600 mb-1">نامک (slug)</label>
                <input type="text" name="slug" value="{{ old('slug', $postCategory->slug) }}" required
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                @error('slug')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- دسته والد --}}
            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-600 mb-1">دسته والد (اختیاری)</label>
                <select name="parent_id"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">بدون والد (دسته اصلی)</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}"
                            @selected(old('parent_id', $postCategory->parent_id) == $parent->id)>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- دکمه‌ها --}}
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.post-categories.index') }}"
                   class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition-colors">انصراف</a>
                <button type="submit"
                        class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition-colors">
                    ذخیره تغییرات
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('admin.layouts.app')

@section('title', 'مدیریت نقش‌ها')
@section('page_title', 'نقش‌ها')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">نقش‌ها</h1>
            <p class="text-sm text-gray-500 mt-1">مدیریت نقش‌ها و دسترسی‌ها</p>
        </div>
        <a href="{{ route('admin.roles.create') }}" 
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            نقش جدید
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-start">نام نقش</th>
                        <th class="px-4 py-3 text-center">کاربران</th>
                        <th class="px-4 py-3 text-start">دسترسی‌ها</th>
                        <th class="px-4 py-3 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($roles as $role)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $role->name }}</td>
                        <td class="px-4 py-3 text-center">{{ $role->users_count }}</td>
                        <td class="px-4 py-3">
                            @if($role->permissions->isNotEmpty())
                                <div class="flex flex-wrap gap-1 max-w-xs">
                                    @foreach($role->permissions->take(5) as $perm)
                                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-0.5 rounded-full">{{ $perm->name }}</span>
                                    @endforeach
                                    @if($role->permissions->count() > 5)
                                        <span class="text-xs text-gray-400">+{{ $role->permissions->count() - 5 }}</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-center gap-1">
                                @if($role->name !== 'super-admin')
                                    <a href="{{ route('admin.roles.edit', $role) }}" class="p-2 text-gray-400 hover:text-indigo-600" title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('حذف شود؟')">
                                        @csrf @method('DELETE')
                                        <button class="p-2 text-gray-400 hover:text-rose-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-8 text-gray-400">نقشی یافت نشد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
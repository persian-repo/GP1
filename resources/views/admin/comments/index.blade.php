@extends('admin.layouts.app')

@section('title', 'مدیریت نظرات')
@section('page_title', 'نظرات')

@section('content')
<div class="space-y-6">

    {{-- آمار سریع --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">کل نظرات</p>
                <p class="text-2xl font-bold text-gray-800">{{ $comments->total() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">تأیید شده</p>
                <p class="text-2xl font-bold text-emerald-600">{{ $comments->where('approved', true)->count() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">در انتظار تأیید</p>
                <p class="text-2xl font-bold text-amber-600">{{ $comments->where('approved', false)->count() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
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
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجوی نام، ایمیل یا متن نظر..."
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
        <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4" :class="filtersOpen ? '' : 'hidden sm:grid'">
            {{-- تأیید شده --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">تأیید</label>
                <select name="approved" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    <option value="1" @selected(request('approved') === '1')>تأیید شده</option>
                    <option value="0" @selected(request('approved') === '0')>تأیید نشده</option>
                </select>
            </div>
            {{-- ادمین --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">نویسنده</label>
                <select name="is_admin" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    <option value="1" @selected(request('is_admin') === '1')>ادمین</option>
                    <option value="0" @selected(request('is_admin') === '0')>کاربر</option>
                </select>
            </div>
            {{-- امتیاز --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">امتیاز</label>
                <select name="rating" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" @selected(request('rating') == $i)>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            {{-- نوع --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">مربوط به</label>
                <select name="type" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    <option value="product" @selected(request('type') === 'product')>محصول</option>
                    <option value="post" @selected(request('type') === 'post')>نوشته</option>
                </select>
            </div>
            {{-- والد --}}
            <div>
                <label class="block text-xs text-gray-500 mb-1">نوع نظر</label>
                <select name="parent" onchange="this.form.submit()" form="filterForm"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">همه</option>
                    <option value="root" @selected(request('parent') === 'root')>نظر اصلی</option>
                    <option value="reply" @selected(request('parent') === 'reply')>پاسخ</option>
                </select>
            </div>
        </div>
        {{-- فرم مخفی برای submit سلکت‌ها --}}
        <form id="filterForm" method="GET" class="hidden"></form>
    </div>

    {{-- جدول نظرات --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 font-medium">
                    <tr>
                        <th class="px-4 py-3 text-start">کاربر</th>
                        <th class="px-4 py-3 text-start">پیام</th>
                        <th class="px-4 py-3 text-start">مربوط به</th>
                        <th class="px-4 py-3 text-center">امتیاز</th>
                        <th class="px-4 py-3 text-center">پاسخ‌ها</th>
                        <th class="px-4 py-3 text-center">وضعیت</th>
                        <th class="px-4 py-3 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($comments as $comment)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        {{-- کاربر --}}
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $comment->name ?? $comment->user?->name ?? 'ناشناس' }}</div>
                            <div class="text-xs text-gray-400">{{ $comment->email ?? $comment->user?->email ?? '' }}</div>
                            @if($comment->is_admin)
                                <span class="mt-1 inline-block bg-indigo-50 text-indigo-700 text-xs px-1.5 py-0.5 rounded">ادمین</span>
                            @endif
                        </td>
                        {{-- پیام --}}
                        <td class="px-4 py-3">
                            <p class="text-gray-700 line-clamp-2">{{ \Illuminate\Support\Str::limit($comment->message, 100) }}</p>
                            <span class="text-xs text-gray-400 mt-1">{{ $comment->created_at?->format('Y/m/d H:i') }}</span>
                        </td>
                        {{-- مربوط به --}}
                        <td class="px-4 py-3">
                            @if($comment->commentable)
                                <span class="font-medium text-gray-800">{{ $comment->commentable->title ?? $comment->commentable->name ?? '—' }}</span>
                                <div class="text-xs text-gray-400">
                                    {{ class_basename($comment->commentable_type) === 'Product' ? 'محصول' : 'نوشته' }}
                                </div>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        {{-- امتیاز --}}
                        <td class="px-4 py-3 text-center">
                            @if($comment->rating)
                                <div class="flex items-center justify-center gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $comment->rating ? 'text-amber-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        {{-- پاسخ‌ها --}}
                        <td class="px-4 py-3 text-center">
                            @if($comment->replies_count > 0)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">
                                    {{ $comment->replies_count }}
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        {{-- وضعیت تأیید --}}
                        <td class="px-4 py-3 text-center">
                            @if($comment->approved)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">تأیید شده</span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700">تأیید نشده</span>
                            @endif
                        </td>
                        {{-- عملیات --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                {{-- تأیید/رد --}}
                                @if(!$comment->approved)
                                    <form method="POST" action="{{ route('admin.comments.approve', $comment) }}" class="inline">
                                        @csrf
                                        <button class="p-2 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="تأیید">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.comments.unapprove', $comment) }}" class="inline">
                                        @csrf
                                        <button class="p-2 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="رد تأیید">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>
                                @endif
                                {{-- ویرایش --}}
                                <a href="{{ route('admin.comments.edit', $comment) }}" class="p-2 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="ویرایش">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                {{-- حذف --}}
                                <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('آیا از حذف این نظر مطمئن هستید؟')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="حذف">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-gray-400">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                <span>هیچ نظری یافت نشد.</span>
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
        {{ $comments->links() }}
    </div>
</div>
@endsection
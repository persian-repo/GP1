@extends('admin.layouts.app')

@section('title', 'جزئیات نظر')
@section('page_title', 'جزئیات نظر')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- هدر + دکمه‌ها --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.comments.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition-colors mb-2">
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                بازگشت به لیست نظرات
            </a>
            <h1 class="text-2xl font-bold text-gray-800">نظر #{{ $comment->id }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @if(!$comment->approved)
                <form method="POST" action="{{ route('admin.comments.approve', $comment) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-emerald-50 text-emerald-700 rounded-xl text-sm hover:bg-emerald-100 transition-colors">تأیید</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.comments.unapprove', $comment) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-amber-50 text-amber-700 rounded-xl text-sm hover:bg-amber-100 transition-colors">رد تأیید</button>
                </form>
            @endif
            <a href="{{ route('admin.comments.edit', $comment) }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm hover:bg-gray-50 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                ویرایش
            </a>
        </div>
    </div>

    {{-- کارت اصلی نظر --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-sm">
                    {{ mb_substr($comment->name ?? $comment->user?->name ?? 'ن', 0, 1) }}
                </div>
                <div>
                    <div class="font-semibold text-gray-800">{{ $comment->name ?? $comment->user?->name ?? 'ناشناس' }}</div>
                    <div class="text-xs text-gray-400">{{ $comment->email ?? $comment->user?->email ?? '' }}</div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if($comment->is_admin)
                    <span class="bg-indigo-50 text-indigo-700 text-xs px-2 py-0.5 rounded-full">ادمین</span>
                @endif
                @if($comment->approved)
                    <span class="bg-emerald-50 text-emerald-700 text-xs px-2 py-0.5 rounded-full">تأیید شده</span>
                @else
                    <span class="bg-amber-50 text-amber-700 text-xs px-2 py-0.5 rounded-full">تأیید نشده</span>
                @endif
            </div>
        </div>

        {{-- امتیاز --}}
        @if($comment->rating)
            <div class="flex items-center gap-1 mb-4">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= $comment->rating ? 'text-amber-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                @endfor
            </div>
        @endif

        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $comment->message }}</p>

        <div class="mt-4 pt-4 border-t text-xs text-gray-400 flex flex-wrap gap-4">
            <span>{{ $comment->created_at?->format('Y/m/d H:i') }}</span>
            @if($comment->commentable)
                <a href="{{ $comment->commentable_type === 'App\\Models\\Product' ? route('admin.products.edit', $comment->commentable_id) : route('admin.posts.edit', $comment->commentable_id) }}" class="hover:text-indigo-600">
                    {{ class_basename($comment->commentable_type) === 'Product' ? 'محصول' : 'نوشته' }}: {{ $comment->commentable->title ?? $comment->commentable->name ?? '#' . $comment->commentable_id }}
                </a>
            @endif
        </div>
    </div>

    {{-- پاسخ‌ها --}}
    @if($comment->replies->isNotEmpty())
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                پاسخ‌ها ({{ $comment->replies->count() }})
            </h3>
            <div class="space-y-4">
                @foreach($comment->replies as $reply)
                    <div class="bg-gray-50 rounded-2xl p-4 mr-6 border-r-2 border-indigo-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs">
                                    {{ mb_substr($reply->user?->name ?? 'ا', 0, 1) }}
                                </div>
                                <span class="font-medium text-sm text-gray-800">{{ $reply->user?->name ?? 'ادمین' }}</span>
                                @if($reply->is_admin)
                                    <span class="bg-indigo-100 text-indigo-700 text-xs px-1.5 py-0.5 rounded">ادمین</span>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400">{{ $reply->created_at?->format('Y/m/d H:i') }}</span>
                        </div>
                        <p class="text-gray-700 text-sm whitespace-pre-line">{{ $reply->message }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- فرم پاسخ ادمین --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="font-semibold text-gray-800 mb-4">ارسال پاسخ</h3>
        <form method="POST" action="{{ route('admin.comments.reply', $comment) }}">
            @csrf
            <textarea name="message" rows="3" required
                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                      placeholder="پاسخ شما ...">{{ old('message') }}</textarea>
            @error('message')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror

            <div class="flex items-center gap-3 mt-4">
                <input type="checkbox" name="approved" value="1" checked class="w-4 h-4 rounded border-gray-300 text-indigo-600">
                <span class="text-sm text-gray-600">پاسخ تأیید شود</span>
            </div>
            <button type="submit" class="mt-4 px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm transition-colors">ارسال پاسخ</button>
        </form>
    </div>

</div>
@endsection
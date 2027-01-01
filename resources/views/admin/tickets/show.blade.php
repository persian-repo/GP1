@extends('admin.layouts.app')

@section('title', 'تیکت #' . $ticket->ticket_number)
@section('page_title', 'جزئیات تیکت')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- هدر + دکمه‌ها --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.tickets.index') }}"
               class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 mb-2">
                ← بازگشت به لیست تیکت‌ها
            </a>
            <h1 class="text-xl font-bold text-gray-800">{{ $ticket->subject }}</h1>
            <div class="text-xs text-gray-500 mt-1 font-mono" dir="ltr">{{ $ticket->ticket_number }}</div>
        </div>

        <div class="flex flex-wrap gap-2">
            @if($ticket->status !== 'closed')
                <form method="POST" action="{{ route('admin.tickets.close', $ticket) }}"
                      onsubmit="return confirm('آیا از بستن تیکت مطمئن هستید؟')">
                    @csrf
                    <button type="submit" class="px-3 py-2 bg-rose-50 text-rose-700 rounded-lg text-sm hover:bg-rose-100">
                        بستن تیکت
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.tickets.reopen', $ticket) }}">
                    @csrf
                    <button type="submit" class="px-3 py-2 bg-emerald-50 text-emerald-700 rounded-lg text-sm hover:bg-emerald-100">
                        باز کردن دوباره
                    </button>
                </form>
            @endif

            <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}"
                  onsubmit="return confirm('حذف تیکت و همه پیام‌ها و پیوست‌ها؟')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 py-2 bg-rose-600 text-white rounded-lg text-sm hover:bg-rose-700">
                    حذف تیکت
                </button>
            </form>
        </div>
    </div>

    {{-- اطلاعات تیکت + وضعیت --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">اطلاعات کاربر</h3>
            <div class="space-y-1.5 text-sm">
                <div><span class="text-gray-500">نام: </span>{{ $ticket->user?->name ?? '—' }}</div>
                <div><span class="text-gray-500">ایمیل: </span>{{ $ticket->user?->email ?? '—' }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">اطلاعات تیکت</h3>
            <div class="space-y-1.5 text-sm">
                <div><span class="text-gray-500">ایجاد: </span>{{ $ticket->created_at->format('Y/m/d H:i') }}</div>
                <div><span class="text-gray-500">آخرین بروزرسانی: </span>{{ $ticket->last_reply_at?->diffForHumans() ?? '—' }}</div>
                @if($ticket->order)
                    <div><span class="text-gray-500">سفارش: </span><span class="font-mono" dir="ltr">{{ $ticket->order->tracking_code }}</span></div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">بروزرسانی وضعیت</h3>
            <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="space-y-2">
                @csrf @method('PATCH')
                <select name="status"
                        class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    <option value="open"    @selected($ticket->status === 'open')>باز</option>
                    <option value="pending" @selected($ticket->status === 'pending')>در انتظار</option>
                    <option value="closed"  @selected($ticket->status === 'closed')>بسته</option>
                </select>
                <select name="priority"
                        class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    <option value="low"    @selected($ticket->priority === 'low')>کم</option>
                    <option value="normal" @selected($ticket->priority === 'normal')>عادی</option>
                    <option value="high"   @selected($ticket->priority === 'high')>فوری</option>
                </select>
                <button type="submit" class="w-full px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">
                    ذخیره
                </button>
            </form>
        </div>

    </div>

    {{-- گفتگو --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800">پیام‌ها ({{ $ticket->messages->count() }})</h3>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach($ticket->messages as $message)
                <div class="p-5 {{ $message->is_admin ? 'bg-indigo-50/50' : '' }}">
                    <div class="flex items-center justify-between gap-3 mb-2">
                        <div class="flex items-center gap-2 text-sm">
                            <span class="font-semibold text-gray-800">
                                {{ $message->is_admin ? 'پشتیبانی' : ($message->user?->name ?? 'کاربر') }}
                            </span>
                            @if($message->is_admin)
                                <span class="text-xs px-2 py-0.5 bg-indigo-600 text-white rounded">ادمین</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-gray-400">{{ $message->created_at->format('Y/m/d H:i') }}</span>
                            @if(!$loop->first)
                                <form method="POST"
                                      action="{{ route('admin.tickets.messages.destroy', [$ticket, $message]) }}"
                                      onsubmit="return confirm('این پیام حذف شود؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800">حذف</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="text-sm text-gray-700 leading-7 whitespace-pre-wrap">{{ $message->message }}</div>

                    @if($message->attachments->isNotEmpty())
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($message->attachments as $file)
                                <div class="flex items-center gap-2 px-2.5 py-1 bg-white border border-gray-200 rounded text-xs">
                                    <a href="{{ asset('storage/' . $file->file_path) }}"
                                       target="_blank" rel="noopener" class="text-indigo-600 hover:underline">
                                        {{ $file->file_name }}
                                    </a>
                                    <span class="text-gray-400">({{ number_format($file->file_size / 1024, 0) }} KB)</span>
                                    <form method="POST"
                                          action="{{ route('admin.tickets.attachments.destroy', [$ticket, $message, $file]) }}"
                                          onsubmit="return confirm('این فایل حذف شود؟')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800">✕</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- فرم پاسخ ادمین --}}
    @if($ticket->status !== 'closed')
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">پاسخ به کاربر</h3>
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}"
                  enctype="multipart/form-data">
                @csrf

                <textarea name="message" rows="4" required maxlength="5000"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-400"
                          placeholder="پاسخ خود را بنویسید..."></textarea>
                @error('message')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                <div class="mt-2">
                    <input type="file" name="attachments[]" multiple
                           accept=".jpg,.jpeg,.png,.webp,.pdf,.zip,.txt"
                           class="text-sm">
                    <p class="text-xs text-gray-400 mt-1">حداکثر ۵ فایل، هر فایل تا ۵ مگابایت</p>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">
                        ارسال پاسخ
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="bg-gray-50 rounded-2xl border border-gray-200 p-6 text-center text-sm text-gray-500">
            این تیکت بسته شده است. برای ارسال پاسخ، ابتدا آن را باز کنید.
        </div>
    @endif

</div>

@endsection
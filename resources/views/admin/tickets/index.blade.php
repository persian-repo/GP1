@extends('admin.layouts.app')

@section('title', 'تیکت‌ها')
@section('page_title', 'مدیریت تیکت‌ها')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    {{-- هدر + فیلتر --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <form method="GET" action="{{ route('admin.tickets.index') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">

            <div>
                <label class="text-xs font-medium text-gray-600 block mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="شماره، موضوع، نام یا ایمیل"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-400">
            </div>

            <div>
                <label class="text-xs font-medium text-gray-600 block mb-1">وضعیت</label>
                <select name="status" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    <option value="">همه</option>
                    <option value="open"    @selected(request('status') === 'open')>باز</option>
                    <option value="pending" @selected(request('status') === 'pending')>در انتظار</option>
                    <option value="closed"  @selected(request('status') === 'closed')>بسته</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-medium text-gray-600 block mb-1">اولویت</label>
                <select name="priority" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    <option value="">همه</option>
                    <option value="low"    @selected(request('priority') === 'low')>کم</option>
                    <option value="normal" @selected(request('priority') === 'normal')>عادی</option>
                    <option value="high"   @selected(request('priority') === 'high')>فوری</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
                    فیلتر
                </button>
                <a href="{{ route('admin.tickets.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">
                    پاک
                </a>
            </div>
        </form>
    </div>

    {{-- جدول --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 text-xs">
                    <tr>
                        <th class="px-4 py-3 text-right">شماره</th>
                        <th class="px-4 py-3 text-right">موضوع</th>
                        <th class="px-4 py-3 text-right">کاربر</th>
                        <th class="px-4 py-3 text-center">اولویت</th>
                        <th class="px-4 py-3 text-center">وضعیت</th>
                        <th class="px-4 py-3 text-center">آخرین فعالیت</th>
                        <th class="px-4 py-3 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tickets as $ticket)
                        @php
                            $statusColor = match($ticket->status) {
                                'open'    => 'bg-emerald-50 text-emerald-700',
                                'pending' => 'bg-amber-50 text-amber-700',
                                'closed'  => 'bg-gray-100 text-gray-600',
                                default   => 'bg-gray-100 text-gray-600',
                            };
                            $statusLabel = match($ticket->status) {
                                'open'    => 'باز',
                                'pending' => 'در انتظار',
                                'closed'  => 'بسته',
                                default   => $ticket->status,
                            };
                            $priorityColor = match($ticket->priority) {
                                'high' => 'bg-rose-50 text-rose-700',
                                'low'  => 'bg-lime-50 text-lime-700',
                                default => 'bg-gray-50 text-gray-600',
                            };
                            $priorityLabel = match($ticket->priority) {
                                'high'   => 'فوری',
                                'normal' => 'عادی',
                                'low'    => 'کم',
                                default  => $ticket->priority,
                            };
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs text-gray-500" dir="ltr">{{ $ticket->ticket_number }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800 max-w-xs truncate">{{ $ticket->subject }}</td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $ticket->user?->name ?? '—' }}
                                <div class="text-xs text-gray-400">{{ $ticket->user?->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-xs {{ $priorityColor }}">{{ $priorityLabel }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-xs {{ $statusColor }}">{{ $statusLabel }}</span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-gray-500">
                                {{ $ticket->last_reply_at?->diffForHumans() ?? $ticket->created_at->diffForHumans() }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('admin.tickets.show', $ticket) }}"
                                   class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">مشاهده</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-gray-400 text-sm">تیکتی یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tickets->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>

</div>

@endsection
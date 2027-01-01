@extends('layouts.front')

@section('title', $ticket->subject . ' | ' . config('app.name'))

@section('content')

<style>
    .tk-page { max-width: 820px; margin: 0 auto; padding: 1.75rem 0 1rem; }

    .breadcrumbs {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.82rem;
        color: var(--muted);
        margin-bottom: 1.25rem;
    }
    .breadcrumbs a { color: var(--muted); }
    .breadcrumbs a:hover { color: var(--accent); text-decoration: none; }
    .breadcrumbs .sep { color: #d4d4d0; }
    .breadcrumbs .current { color: var(--ink); font-weight: 500; }

    /* ─── هدر تیکت ─── */
    .tk-header {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.25rem;
    }
    .tk-header-title {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 0.5rem;
    }
    .tk-header h1 {
        font-size: 1.15rem;
        color: var(--ink);
        margin: 0;
        font-weight: 700;
        line-height: 1.5;
        flex: 1;
        min-width: 0;
    }
    .tk-header-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.8rem;
        color: var(--muted);
    }
    .tk-header-meta strong { color: var(--ink); font-weight: 700; }

    .tk-badge {
        display: inline-block;
        padding: 0.2rem 0.65rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .tk-open    { background: var(--accent-light); color: var(--accent-dark); }
    .tk-pending { background: #fef3c7; color: #92400e; }
    .tk-closed  { background: #e5e7eb; color: #4b5563; }
    .tk-high    { background: #fee2e2; color: #991b1b; }
    .tk-normal  { background: var(--paper); color: var(--muted); }
    .tk-low     { background: #ecfccb; color: #365314; }

    /* ─── پیام‌ها ─── */
    .msg-list { display: flex; flex-direction: column; gap: 0.9rem; }

    .msg {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.1rem 1.25rem;
    }
    .msg.admin {
        background: #f0fdfa;
        border-right: 3px solid var(--accent);
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .msg-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.6rem;
        flex-wrap: wrap;
    }
    .msg-author {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--ink);
    }
    .msg-author .badge-admin {
        font-size: 0.68rem;
        background: var(--accent);
        color: #fff;
        padding: 0.1rem 0.45rem;
        border-radius: 3px;
        font-weight: 700;
    }
    .msg-date { font-size: 0.75rem; color: var(--muted); }

    .msg-body {
        font-size: 0.9rem;
        line-height: 1.85;
        color: #3f3f3f;
        white-space: pre-wrap;
        word-break: break-word;
    }

    /* ─── پیوست‌ها ─── */
    .attachments {
        margin-top: 0.85rem;
        padding-top: 0.85rem;
        border-top: 1px solid var(--divider);
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .attach-item {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.75rem;
        background: var(--paper);
        border-radius: var(--radius);
        font-size: 0.8rem;
        color: var(--ink);
        text-decoration: none;
        transition: background 0.15s;
    }
    .attach-item:hover { background: var(--accent-light); color: var(--accent-dark); text-decoration: none; }
    .attach-size { font-size: 0.7rem; color: var(--muted); }

    /* ─── فرم پاسخ ─── */
    .reply-form {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        margin-top: 1.5rem;
    }
    .reply-form h3 {
        font-size: 0.95rem;
        color: var(--ink);
        margin: 0 0 1rem;
    }
    .reply-form textarea,
    .reply-form input[type="file"] {
        width: 100%;
        padding: 0.65rem 0.9rem;
        background: var(--paper);
        border: 0;
        border-radius: var(--radius);
        font-size: 0.88rem;
        color: var(--ink);
        font-family: inherit;
        margin-bottom: 0.65rem;
    }
    .reply-form textarea { resize: vertical; min-height: 110px; }
    .reply-form textarea:focus,
    .reply-form input:focus { outline: 2px solid var(--accent); outline-offset: 1px; }

    .reply-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    .btn-send {
        padding: 0.65rem 1.5rem;
        background: var(--accent);
        color: #fff;
        border: 0;
        border-radius: var(--radius);
        font-size: 0.88rem;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-send:hover { background: var(--accent-dark); }
    .btn-send:disabled { opacity: 0.6; cursor: wait; }

    .btn-secondary {
        padding: 0.55rem 1rem;
        background: var(--paper);
        color: var(--muted);
        border: 0;
        border-radius: var(--radius);
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-secondary:hover { background: #ececea; color: var(--ink); }

    .closed-notice {
        background: #f9fafb;
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        text-align: center;
        font-size: 0.88rem;
        color: var(--muted);
        margin-top: 1.5rem;
    }
    .closed-notice form { display: inline-block; margin-top: 0.75rem; }
</style>

<div class="tk-page">

    <nav class="breadcrumbs">
        <a href="{{ route('tickets.index') }}">تیکت‌های من</a>
        <span class="sep">/</span>
        <span class="current">{{ $ticket->ticket_number }}</span>
    </nav>

    @php
        $statusClass = match($ticket->status) {
            'open'    => 'tk-open',
            'pending' => 'tk-pending',
            'closed'  => 'tk-closed',
            default   => 'tk-normal',
        };
        $statusLabel = match($ticket->status) {
            'open'    => 'باز',
            'pending' => 'در انتظار',
            'closed'  => 'بسته',
            default   => $ticket->status,
        };
        $priorityClass = match($ticket->priority) {
            'high' => 'tk-high',
            'low'  => 'tk-low',
            default => 'tk-normal',
        };
        $priorityLabel = match($ticket->priority) {
            'high'   => 'فوری',
            'normal' => 'عادی',
            'low'    => 'کم',
            default  => $ticket->priority,
        };
    @endphp

    {{-- هدر --}}
    <div class="tk-header">
        <div class="tk-header-title">
            <h1>{{ $ticket->subject }}</h1>
            <span class="tk-badge {{ $statusClass }}">{{ $statusLabel }}</span>
        </div>
        <div class="tk-header-meta">
            <span>شماره: <strong style="font-family:monospace; direction:ltr;">{{ $ticket->ticket_number }}</strong></span>
            <span>اولویت: <span class="tk-badge {{ $priorityClass }}">{{ $priorityLabel }}</span></span>
            <span>ایجاد: {{ $ticket->created_at->format('Y/m/d H:i') }}</span>
            @if($ticket->order)
                <span>سفارش: <strong>{{ $ticket->order->tracking_code }}</strong></span>
            @endif
        </div>
    </div>

    {{-- پیام‌ها --}}
    <div class="msg-list">
        @foreach($ticket->messages as $message)
            <div class="msg {{ $message->is_admin ? 'admin' : '' }}">
                <div class="msg-head">
                    <div class="msg-author">
                        @if($message->is_admin)
                            پشتیبانی
                            <span class="badge-admin">ادمین</span>
                        @else
                            {{ $message->user?->name ?? 'شما' }}
                        @endif
                    </div>
                    <span class="msg-date">{{ $message->created_at->format('Y/m/d H:i') }}</span>
                </div>

                <div class="msg-body">{{ $message->message }}</div>

                @if($message->attachments->isNotEmpty())
                    <div class="attachments">
                        @foreach($message->attachments as $file)
                            <a href="{{ asset('storage/' . $file->file_path) }}"
                               target="_blank" rel="noopener" class="attach-item">
                                📎 {{ $file->file_name }}
                                <span class="attach-size">({{ number_format($file->file_size / 1024, 0) }} KB)</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- فرم پاسخ یا اطلاع‌رسانی بسته بودن --}}
    @if($ticket->status !== 'closed')
        <div class="reply-form">
            <h3>پاسخ شما</h3>
            <form method="POST" action="{{ route('tickets.reply', $ticket) }}"
                  enctype="multipart/form-data"
                  onsubmit="var b=this.querySelector('.btn-send');b.disabled=true;b.textContent='در حال ارسال...';">
                @csrf
                <textarea name="message" rows="4" required maxlength="5000"
                          placeholder="پاسخ خود را بنویسید...">{{ old('message') }}</textarea>
                @error('message')
                    <span class="form-error" style="display:block;color:#b91c1c;font-size:0.78rem;margin-bottom:0.5rem;">{{ $message }}</span>
                @enderror

                <input type="file" name="attachments[]" accept=".jpg,.jpeg,.png,.webp,.pdf,.zip,.txt" multiple>

                <div class="reply-actions">
                    <button type="button" class="btn-secondary"
                            onclick="if(confirm('آیا از بستن این تیکت مطمئن هستید؟')){document.getElementById('close-form').submit();}">
                        بستن تیکت
                    </button>
                    <button type="submit" class="btn-send">ارسال پاسخ</button>
                </div>
            </form>

            <form id="close-form" method="POST" action="{{ route('tickets.close', $ticket) }}" style="display:none;">
                @csrf
            </form>
        </div>
    @else
        <div class="closed-notice">
            این تیکت بسته شده است. اگر نیاز به ادامه پیگیری دارید، آن را دوباره باز کنید.
            <form method="POST" action="{{ route('tickets.reopen', $ticket) }}">
                @csrf
                <button type="submit" class="btn-secondary">باز کردن دوباره</button>
            </form>
        </div>
    @endif

</div>

@endsection
@extends('layouts.front')

@section('title', 'تیکت‌های من | ' . config('app.name'))

@section('content')

<style>
    .tk-page { padding: 1.75rem 0 1rem; }

    .page-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--divider);
    }
    .page-head h1 {
        font-size: 1.25rem;
        color: var(--ink);
        position: relative;
        padding-right: 0.9rem;
        margin: 0;
        font-weight: 700;
    }
    .page-head h1::before {
        content: "";
        position: absolute;
        right: 0;
        top: 0.35em;
        bottom: 0.35em;
        width: 3px;
        background: var(--accent);
        border-radius: 2px;
    }

    .btn-new {
        display: inline-block;
        padding: 0.55rem 1.1rem;
        background: var(--accent);
        color: #fff;
        border-radius: var(--radius);
        font-size: 0.86rem;
        font-weight: 700;
    }
    .btn-new:hover { background: var(--accent-dark); color: #fff; text-decoration: none; }

    /* ─── لیست تیکت ─── */
    .tk-list { display: flex; flex-direction: column; gap: 0.75rem; }

    .tk-item {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 1rem 1.15rem;
        display: block;
        color: inherit;
        transition: background 0.15s;
    }
    .tk-item:hover { background: #fefdfb; text-decoration: none; }
    .tk-item:hover .tk-subject { color: var(--accent); }

    .tk-item-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.4rem;
        flex-wrap: wrap;
    }
    .tk-subject {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--ink);
        transition: color 0.15s;
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .tk-number {
        font-size: 0.75rem;
        color: var(--muted);
        font-family: monospace;
        direction: ltr;
    }

    .tk-item-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        font-size: 0.78rem;
        color: var(--muted);
        margin-top: 0.35rem;
    }

    .tk-badge {
        display: inline-block;
        padding: 0.15rem 0.55rem;
        border-radius: 4px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .tk-open    { background: var(--accent-light); color: var(--accent-dark); }
    .tk-pending { background: #fef3c7; color: #92400e; }
    .tk-closed  { background: #e5e7eb; color: #4b5563; }
    .tk-high    { background: #fee2e2; color: #991b1b; }
    .tk-normal  { background: var(--paper); color: var(--muted); }
    .tk-low     { background: #ecfccb; color: #365314; }

    /* ─── حالت خالی ─── */
    .empty-state {
        background: var(--surface);
        border-radius: var(--radius-lg);
        padding: 3rem 1.5rem;
        text-align: center;
    }
    .empty-state p {
        color: var(--muted);
        font-size: 0.92rem;
        margin: 0 0 1.25rem;
    }

    /* ─── صفحه‌بندی ─── */
    .pagination-wrap {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--divider);
    }
    .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        align-items: center;
        justify-content: center;
    }
    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 0.7rem;
        background: var(--surface);
        color: var(--ink);
        border-radius: var(--radius);
        font-size: 0.84rem;
        font-weight: 500;
    }
    .page-btn:hover { background: var(--accent-light); color: var(--accent-dark); text-decoration: none; }
    .page-btn.current { background: var(--accent); color: #fff; font-weight: 700; }
    .page-btn.disabled { color: var(--muted); opacity: 0.5; pointer-events: none; }
</style>

<div class="tk-page">

    <div class="page-head">
        <h1>تیکت‌های من</h1>
        <a href="{{ route('tickets.create') }}" class="btn-new">+ تیکت جدید</a>
    </div>

    @if($tickets->count())

        <div class="tk-list">
            @foreach($tickets as $ticket)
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

                <a href="{{ route('tickets.show', $ticket) }}" class="tk-item">
                    <div class="tk-item-head">
                        <div class="tk-subject">{{ $ticket->subject }}</div>
                        <span class="tk-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                    <div class="tk-item-meta">
                        <span class="tk-number">{{ $ticket->ticket_number }}</span>
                        <span>اولویت: <span class="tk-badge {{ $priorityClass }}">{{ $priorityLabel }}</span></span>
                        <span>آخرین بروزرسانی: {{ $ticket->last_reply_at?->diffForHumans() ?? $ticket->created_at->diffForHumans() }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        @if($tickets->hasPages())
            <div class="pagination-wrap">
                <nav class="pagination">
                    @if($tickets->onFirstPage())
                        <span class="page-btn disabled">قبلی</span>
                    @else
                        <a href="{{ $tickets->previousPageUrl() }}" class="page-btn">قبلی</a>
                    @endif
                    @foreach($tickets->getUrlRange(max(1, $tickets->currentPage() - 2), min($tickets->lastPage(), $tickets->currentPage() + 2)) as $page => $url)
                        @if($page == $tickets->currentPage())
                            <span class="page-btn current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($tickets->hasMorePages())
                        <a href="{{ $tickets->nextPageUrl() }}" class="page-btn">بعدی</a>
                    @else
                        <span class="page-btn disabled">بعدی</span>
                    @endif
                </nav>
            </div>
        @endif

    @else
        <div class="empty-state">
            <p>هنوز تیکتی ثبت نکرده‌اید.</p>
            <a href="{{ route('tickets.create') }}" class="btn-new">اولین تیکت را باز کنید</a>
        </div>
    @endif

</div>

@endsection
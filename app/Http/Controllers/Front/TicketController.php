<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    /* ─────────── لیست تیکت‌های کاربر ─────────── */
    public function index()
    {
        $tickets = Ticket::query()
            ->where('user_id', auth()->id())
            ->with(['latestMessage'])
            ->latestActivity()
            ->paginate(10)
            ->withQueryString();

        return view('front.tickets.index', compact('tickets'));
    }

    /* ─────────── فرم تیکت جدید ─────────── */
    public function create()
    {
        $orders = auth()->user()
            ->orders()
            ->latest()
            ->limit(20)
            ->get(['id', 'tracking_code', 'created_at']);

        return view('front.tickets.create', compact('orders'));
    }

    /* ─────────── ذخیره تیکت جدید ─────────── */
    public function store(Request $request)
    {
        $data = $request->validate([
            'subject'       => ['required', 'string', 'max:255'],
            'priority'      => ['required', 'in:low,normal,high'],
            'order_id'      => ['nullable', 'integer', 'exists:orders,id'],
            'message'       => ['required', 'string', 'max:5000'],
            'attachments'   => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,webp,pdf,zip,txt'],
        ], [
            'subject.required'  => 'موضوع تیکت را وارد کنید.',
            'message.required'  => 'متن پیام را وارد کنید.',
            'attachments.*.max' => 'حجم هر فایل نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        // بررسی مالکیت سفارش (اگر کاربر دستی order_id را عوض کند)
        if (!empty($data['order_id'])) {
            $owns = auth()->user()->orders()->whereKey($data['order_id'])->exists();
            if (!$owns) {
                $data['order_id'] = null;
            }
        }

        $ticket = DB::transaction(function () use ($data, $request) {
            $ticket = Ticket::create([
                'user_id'      => auth()->id(),
                'order_id'     => $data['order_id'] ?? null,
                'ticket_number' => $this->generateTicketNumber(),
                'subject'      => $data['subject'],
                'priority'     => $data['priority'],
                'status'       => 'open',
                'last_reply_at' => now(),
            ]);

            $message = $ticket->messages()->create([
                'user_id'  => auth()->id(),
                'is_admin' => false,
                'message'  => $data['message'],
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('tickets', 'public');

                    $message->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            return $ticket;
        });

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'تیکت شما ثبت شد. پاسخ از طریق همین صفحه پیگیری می‌شود.');
    }

    /* ─────────── نمایش تیکت ─────────── */
    public function show(Ticket $ticket)
    {
        $this->authorizeOwner($ticket);

        $ticket->load([
            'order:id,tracking_code',
            'messages.user:id,name',
            'messages.attachments',
        ]);

        return view('front.tickets.show', compact('ticket'));
    }

    /* ─────────── پاسخ کاربر ─────────── */
    public function reply(Request $request, Ticket $ticket)
    {
        $this->authorizeOwner($ticket);

        if ($ticket->status === 'closed') {
            return back()->with('error', 'این تیکت بسته شده است. لطفاً تیکت جدید باز کنید.');
        }

        $data = $request->validate([
            'message'       => ['required', 'string', 'max:5000'],
            'attachments'   => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,webp,pdf,zip,txt'],
        ]);

        DB::transaction(function () use ($ticket, $data, $request) {
            $message = $ticket->messages()->create([
                'user_id'  => auth()->id(),
                'is_admin' => false,
                'message'  => $data['message'],
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('tickets', 'public');
                    $message->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            $ticket->update([
                'status'        => 'open',
                'last_reply_at' => now(),
            ]);
        });

        return back()->with('success', 'پاسخ شما ثبت شد.');
    }

    /* ─────────── بستن تیکت ─────────── */
    public function close(Ticket $ticket)
    {
        $this->authorizeOwner($ticket);

        if (method_exists($ticket, 'close')) {
            $ticket->close();
        } else {
            $ticket->update(['status' => 'closed', 'closed_at' => now()]);
        }

        return back()->with('success', 'تیکت بسته شد.');
    }

    /* ─────────── باز کردن دوباره ─────────── */
    public function reopen(Ticket $ticket)
    {
        $this->authorizeOwner($ticket);

        if (method_exists($ticket, 'reopen')) {
            $ticket->reopen();
        } else {
            $ticket->update(['status' => 'open', 'closed_at' => null]);
        }

        return back()->with('success', 'تیکت دوباره باز شد.');
    }

    /* ─────────── کمکی‌ها ─────────── */
    private function authorizeOwner(Ticket $ticket): void
    {
        abort_unless($ticket->user_id === auth()->id(), 403);
    }

    private function generateTicketNumber(): string
    {
        return 'TK-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
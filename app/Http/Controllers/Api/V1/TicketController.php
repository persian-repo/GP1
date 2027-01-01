<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\TicketResource;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tickets = Ticket::query()
            ->where('user_id', $request->user()->id)
            ->with(['latestMessage'])
            ->latestActivity()
            ->paginate(10);

        return response()->json([
            'success'    => true,
            'data'       => TicketResource::collection($tickets->items())->resolve(),
            'pagination' => [
                'current_page' => $tickets->currentPage(),
                'last_page'    => $tickets->lastPage(),
                'per_page'     => $tickets->perPage(),
                'total'        => $tickets->total(),
                'has_more'     => $tickets->hasMorePages(),
            ],
        ]);
    }

    /** داده‌های فرم تیکت جدید: سفارش‌های اخیر کاربر */
    public function createData(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->latest()
            ->limit(20)
            ->get(['id', 'tracking_code', 'created_at']);

        return response()->json([
            'success' => true,
            'orders'  => $orders,
        ]);
    }

    public function store(Request $request): JsonResponse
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

        if (!empty($data['order_id'])) {
            $owns = $request->user()->orders()->whereKey($data['order_id'])->exists();
            if (!$owns) {
                $data['order_id'] = null;
            }
        }

        $ticket = DB::transaction(function () use ($data, $request) {
            $ticket = Ticket::create([
                'user_id'       => $request->user()->id,
                'order_id'      => $data['order_id'] ?? null,
                'ticket_number' => $this->generateTicketNumber(),
                'subject'       => $data['subject'],
                'priority'      => $data['priority'],
                'status'        => 'open',
                'last_reply_at' => now(),
            ]);

            $message = $ticket->messages()->create([
                'user_id'  => $request->user()->id,
                'is_admin' => false,
                'message'  => $data['message'],
            ]);

            $this->storeAttachments($request, $message);

            return $ticket;
        });

        $ticket->load([
            'order:id,tracking_code',
            'messages.user:id,name',
            'messages.attachments',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تیکت شما ثبت شد.',
            'data'    => new TicketResource($ticket),
        ], 201);
    }

    public function show(Request $request, Ticket $ticket): JsonResponse
    {
        $this->authorizeOwner($request, $ticket);

        $ticket->load([
            'order:id,tracking_code',
            'messages.user:id,name',
            'messages.attachments',
        ]);

        return response()->json([
            'success' => true,
            'data'    => new TicketResource($ticket),
        ]);
    }

    public function reply(Request $request, Ticket $ticket): JsonResponse
    {
        $this->authorizeOwner($request, $ticket);

        if ($ticket->status === 'closed') {
            return response()->json([
                'success' => false,
                'message' => 'این تیکت بسته شده است. لطفاً تیکت جدید باز کنید.',
            ], 422);
        }

        $data = $request->validate([
            'message'       => ['required', 'string', 'max:5000'],
            'attachments'   => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,webp,pdf,zip,txt'],
        ]);

        DB::transaction(function () use ($ticket, $data, $request) {
            $message = $ticket->messages()->create([
                'user_id'  => $request->user()->id,
                'is_admin' => false,
                'message'  => $data['message'],
            ]);

            $this->storeAttachments($request, $message);

            $ticket->update([
                'status'        => 'open',
                'last_reply_at' => now(),
            ]);
        });

        $ticket->load(['messages.user:id,name', 'messages.attachments']);

        return response()->json([
            'success' => true,
            'message' => 'پاسخ شما ثبت شد.',
            'data'    => new TicketResource($ticket),
        ]);
    }

    public function close(Request $request, Ticket $ticket): JsonResponse
    {
        $this->authorizeOwner($request, $ticket);

        if (method_exists($ticket, 'close')) {
            $ticket->close();
        } else {
            $ticket->update(['status' => 'closed', 'closed_at' => now()]);
        }

        return response()->json(['success' => true, 'message' => 'تیکت بسته شد.']);
    }

    public function reopen(Request $request, Ticket $ticket): JsonResponse
    {
        $this->authorizeOwner($request, $ticket);

        if (method_exists($ticket, 'reopen')) {
            $ticket->reopen();
        } else {
            $ticket->update(['status' => 'open', 'closed_at' => null]);
        }

        return response()->json(['success' => true, 'message' => 'تیکت دوباره باز شد.']);
    }

    /* ─── کمکی‌ها ─── */

    private function authorizeOwner(Request $request, Ticket $ticket): void
    {
        abort_unless($ticket->user_id === $request->user()->id, 403, 'دسترسی ندارید.');
    }

    private function generateTicketNumber(): string
    {
        return 'TK-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    private function storeAttachments(Request $request, $message): void
    {
        if (!$request->hasFile('attachments')) {
            return;
        }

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
}
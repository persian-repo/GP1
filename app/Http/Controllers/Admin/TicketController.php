<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::query()
            ->with([
                'user:id,name,email',
                'order:id,tracking_code',
                'latestMessage'
            ]);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {

                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")

                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($priority = $request->get('priority')) {
            $query->where('priority', $priority);
        }

        $tickets = $query
            ->latestActivity()
            ->paginate(20)
            ->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load([
            'user:id,name,email',
            'order:id,tracking_code',
            'messages.user:id,name,email',
            'messages.attachments'
        ]);

        return view('admin.tickets.show', compact('ticket'));
    }

    /*
    |--------------------------------------------------------------------------
    | Reply To Ticket
    |--------------------------------------------------------------------------
    */

    public function reply(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'message' => [
                'required',
                'string',
                'max:5000'
            ],

            'attachments.*' => [
                'file',
                'max:5120'
            ],
        ]);

        DB::transaction(function () use ($request, $ticket, $validated) {

            $message = $ticket->messages()->create([
                'user_id' => auth()->id(),
                'is_admin' => true,
                'message' => $validated['message'],
            ]);

            /*
            |--------------------------------------------------------------------------
            | Upload attachments
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('attachments')) {

                foreach ($request->file('attachments') as $file) {

                    $path = $file->store(
                        'tickets',
                        'public'
                    );

                    $message->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Update ticket
            |--------------------------------------------------------------------------
            */

            $ticket->update([
                'last_reply_at' => now(),
                'status' => 'pending',
            ]);
        });

        return back()->with('success', 'پاسخ ارسال شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Update ticket status / priority
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,pending,closed',
            'priority' => 'required|in:low,normal,high',
        ]);

        $ticket->update($validated);

        if ($validated['status'] === 'closed') {
            $ticket->update([
                'closed_at' => now()
            ]);
        } else {
            $ticket->update([
                'closed_at' => null
            ]);
        }

        return back()->with('success', 'تیکت بروزرسانی شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete message
    |--------------------------------------------------------------------------
    */

    public function deleteMessage(Ticket $ticket, TicketMessage $message)
    {
        if ($message->ticket_id !== $ticket->id) {
            abort(404);
        }

        $firstMessage = $ticket->messages()->oldest()->first();

        if ($firstMessage && $firstMessage->id === $message->id) {
            return back()->with(
                'error',
                'پیام اول تیکت قابل حذف نیست.'
            );
        }

        foreach ($message->attachments as $attachment) {

            if ($attachment->file_path) {
                Storage::disk('public')->delete(
                    $attachment->file_path
                );
            }
        }

        $message->attachments()->delete();
        $message->delete();

        return back()->with('success', 'پیام حذف شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete attachment
    |--------------------------------------------------------------------------
    */

    public function deleteAttachment(
        Ticket $ticket,
        TicketMessage $message,
        TicketAttachment $attachment
    ) {

        if ($message->ticket_id !== $ticket->id) {
            abort(404);
        }

        Storage::disk('public')->delete(
            $attachment->file_path
        );

        $attachment->delete();

        return back()->with('success', 'فایل حذف شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Close ticket
    |--------------------------------------------------------------------------
    */

    public function close(Ticket $ticket)
    {
        $ticket->close();

        return back()->with('success', 'تیکت بسته شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Reopen ticket
    |--------------------------------------------------------------------------
    */

    public function reopen(Ticket $ticket)
    {
        $ticket->reopen();

        return back()->with('success', 'تیکت دوباره باز شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete ticket
    |--------------------------------------------------------------------------
    */

    public function destroy(Ticket $ticket)
    {
        foreach ($ticket->messages as $message) {

            foreach ($message->attachments as $attachment) {

                Storage::disk('public')->delete(
                    $attachment->file_path
                );
            }

            $message->attachments()->delete();
        }

        $ticket->messages()->delete();
        $ticket->delete();

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'تیکت حذف شد.');
    }
}

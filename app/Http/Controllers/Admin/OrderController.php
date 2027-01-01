<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;   // ← import نبود، در update() استفاده می‌شد

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()
            ->with(['customer.user'])
            ->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_code', 'like', "%{$search}%")
                    ->orWhereHas('customer.user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status'))         $query->where('status', $request->status);
        if ($request->filled('payment_status')) $query->where('payment_status', $request->payment_status);
        if ($request->filled('payment_method')) $query->where('payment_method', $request->payment_method);
        if ($request->filled('warehouse'))      $query->where('warehouse_id', $request->warehouse);

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load([
            'customer.user',
            'items.product',
            'warehouse',
        ]);

        // آیا مشتری موقعیت را روی نقشه ثبت کرده؟
        $hasLocation = $order->shipping_latitude !== null
                    && $order->shipping_longitude !== null;

        return view('admin.orders.show', compact('order', 'hasLocation'));
    }

    public function edit(Order $order)
    {
        $warehouses = Warehouse::orderBy('name')->get();

        return view('admin.orders.edit', compact('order', 'warehouses'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status'         => ['required', 'string'],
            'payment_status' => ['required', 'string'],
            'payment_method' => ['nullable', 'string'],

            'shipping_recipient_name' => ['required', 'string', 'max:255'],
            'shipping_phone'          => ['required', 'string', 'max:20'],

            'shipping_address_line1'  => ['required', 'string'],
            'shipping_address_line2'  => ['nullable', 'string'],

            // استان/شهر از فرم چک‌اوت حذف شدند → nullable
            'shipping_city'        => ['nullable', 'string'],
            'shipping_state'       => ['nullable', 'string'],
            'shipping_postal_code' => ['nullable', 'string'],
            'shipping_country'     => ['required', 'string'],

            'warehouse_id' => ['nullable', 'exists:warehouses,id'],

            'estimated_delivery_date' => ['nullable', 'date'],
            'actual_delivery_date'    => ['nullable', 'date'],

            // توجه: shipping_latitude/longitude عمداً اینجا نیستند
            // تا اگر فرم ویرایش فیلدی برایشان نداشت، مقادیر قبلی پاک نشوند
        ]);

        $oldStatus = $order->status;

        $order->update($validated);

        if ($oldStatus !== 'cancelled' && $validated['status'] === 'cancelled') {
            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    \App\Models\Product::where('id', $item->product_id)
                        ->increment('stock', $item->quantity);
                }
            });
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'سفارش بروزرسانی شد.');
    }

    public function destroy(Order $order)
    {
        if ($order->status !== 'cancelled') {
            return back()->with('error', 'فقط سفارش لغو شده قابل حذف است.');
        }

        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'سفارش حذف شد.');
    }

    /* ─── Status Management ─── */

    public function markPaid(Order $order)
    {
        $order->update(['payment_status' => 'paid']);
        return back()->with('success', 'وضعیت پرداخت به پرداخت شده تغییر کرد.');
    }

    public function markPending(Order $order)
    {
        $order->update(['payment_status' => 'pending']);
        return back()->with('success', 'وضعیت پرداخت در انتظار قرار گرفت.');
    }

    public function cancel(Order $order)
    {
        if ($order->status === 'cancelled') return back();

        $order->load('items.product');
        $order->restoreProductStock();
        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'سفارش لغو شد و موجودی بازگردانده شد.');
    }

    public function complete(Order $order)
    {
        $order->update([
            'status' => 'completed',
            'actual_delivery_date' => now(),
        ]);

        return back()->with('success', 'سفارش تکمیل شد.');
    }
}
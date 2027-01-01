<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /* ═══════════════════════════════════════════
       فرم پیگیری — فقط کد رهگیری
       ═══════════════════════════════════════════ */
    public function track()
    {
        return view('front.orders.track');
    }

    /* ═══════════════════════════════════════════
       پردازش فرم → هدایت به صفحه موفقیت موجود
       ═══════════════════════════════════════════ */
    public function show(Request $request)
    {
        $data = $request->validate([
            'tracking_code' => ['required', 'string', 'max:50'],
        ], [
            'tracking_code.required' => 'کد رهگیری را وارد کنید.',
        ]);

        $order = Order::where(
            'tracking_code',
            strtoupper(trim($data['tracking_code']))
        )->first();

        if (!$order) {
            return back()
                ->withInput()
                ->with('error', 'سفارشی با این کد رهگیری یافت نشد.');
        }

        // همان روت موجود (order.success) با tracking_code
        return redirect()->route('order.success', $order->tracking_code);
    }

    /* ═══════════════════════════════════════════
       صفحه موفقیت / نتیجه رهگیری
       ═══════════════════════════════════════════ */
    public function success(string $tracking)
    {
        $order = Order::with(['items.product.images', 'warehouse', 'customer'])
            ->where('tracking_code', strtoupper($tracking))
            ->firstOrFail();

        return view('front.orders.success', $this->buildOrderData($order));
    }

    /* ═══════════════════════════════════════════
       ساخت داده‌های مشترک
       ═══════════════════════════════════════════ */
    private function buildOrderData(Order $order): array
    {
        return [
            'order'    => $order,
            'timeline' => $this->buildTimeline($order),
            'summary'  => $this->buildSummary($order),
            'shipping' => $this->buildShipping($order),
            'items'    => $this->buildItems($order),
            'trackUrl' => route('orders.track'),
        ];
    }

    private function buildTimeline(Order $order): array
    {
        if ($order->status === 'cancelled') {
            return [
                ['title' => 'ثبت سفارش', 'done' => true],
                ['title' => 'لغو شده',   'done' => true],
            ];
        }

        return [
            ['title' => 'ثبت سفارش',      'done' => true],
            ['title' => 'آماده‌سازی',     'done' => in_array($order->status, ['processing', 'shipped', 'completed'], true)],
            ['title' => 'ارسال شده',      'done' => in_array($order->status, ['shipped', 'completed'], true)],
            ['title' => 'تحویل داده شده', 'done' => $order->status === 'completed'],
        ];
    }

    private function buildSummary(Order $order): array
    {
        return [
            'tracking_code'  => $order->tracking_code,
            'status'         => $order->status,
            'payment_status' => $order->payment_status,
            'payment_method' => $order->payment_method,
            'subtotal'       => (int) ($order->subtotal ?? 0),
            'shipping_cost'  => (int) ($order->shipping_cost ?? 0),
            'discount'       => (int) ($order->discount_amount ?? 0),
            'total'          => (int) ($order->total_amount ?? 0),
            'created_at'     => $order->created_at?->format('Y/m/d H:i'),
        ];
    }

    private function buildShipping(Order $order): array
    {
        return [
            'name'     => $order->shipping_recipient_name,
            'phone'    => $order->shipping_phone,
            'address1' => $order->shipping_address_line1,
            'address2' => $order->shipping_address_line2,
            'city'     => $order->shipping_city,
            'state'    => $order->shipping_state,
            'postal'   => $order->shipping_postal_code,
            'country'  => $order->shipping_country,
        ];
    }

    private function buildItems(Order $order)
    {
        return $order->items->map(function ($item) {

            $image = null;
            if ($item->product) {
                if (!empty($item->product->thumbnail)) {
                    $image = $item->product->thumbnail;
                } elseif ($item->product->relationLoaded('images') && $item->product->images->isNotEmpty()) {
                    $first = $item->product->images->firstWhere('image') ?? $item->product->images->first();
                    $image = $first?->image;
                }
            }

            $unitPrice = (int) ($item->unit_price ?? 0);
            $qty       = (int) ($item->quantity   ?? 0);
            $total     = (int) ($item->total_price ?? ($unitPrice * $qty));

            return [
                'product_id' => $item->product_id,
                'title'      => $item->product?->title ?? $item->product_title ?? 'محصول حذف شده',
                'image'      => $image,
                'price'      => $unitPrice,
                'quantity'   => $qty,
                'total'      => $total,
                'slug'       => $item->product?->slug,
            ];
        });
    }
}
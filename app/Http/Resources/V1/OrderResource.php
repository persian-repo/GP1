<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $order = $this->resource;

        return [
            'id'             => $order->id,
            'tracking_code'  => $order->tracking_code,
            'status'         => $order->status,
            'payment_status' => $order->payment_status,
            'payment_method' => $order->payment_method,
            'subtotal'       => (int) ($order->subtotal ?? 0),
            'shipping_cost'  => (int) ($order->shipping_cost ?? 0),
            'discount'       => (int) ($order->discount_amount ?? 0),
            'total'          => (int) ($order->total_amount ?? 0),
            'created_at'     => $order->created_at?->format('Y/m/d H:i'),
            'timeline'       => $this->timeline(),
            'shipping'       => $this->shipping(),
            'warehouse'      => $this->whenLoaded('warehouse', function () {
                return [
                    'id'   => $this->warehouse->id,
                    'name' => $this->warehouse->name ?? null,
                ];
            }),
            'items'          => OrderItemResource::collection($this->whenLoaded('items'))->resolve(),
        ];
    }

    private function timeline(): array
    {
        $order = $this->resource;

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

    private function shipping(): array
    {
        $order = $this->resource;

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
}
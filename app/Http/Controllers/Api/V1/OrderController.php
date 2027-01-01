<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * رهگیری / نمایش سفارش با کد رهگیری.
     * GET /api/v1/orders/{trackingCode}
     */
    public function show(Request $request, string $trackingCode): JsonResponse
    {
        $order = Order::with(['items.product.images', 'warehouse', 'customer'])
            ->where('tracking_code', strtoupper(trim($trackingCode)))
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'سفارشی با این کد رهگیری یافت نشد.',
            ], 404);
        }

        // اگر کاربر لاگین است و سفارش متعلق به دیگری است
        if ($request->user() && $order->customer?->user_id && $order->customer->user_id !== $request->user()->id) {
            abort(403, 'شما به این سفارش دسترسی ندارید.');
        }

        return response()->json([
            'success' => true,
            'data'    => new OrderResource($order),
        ]);
    }
}
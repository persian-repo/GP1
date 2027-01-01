<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * شروع پرداخت.
     * POST /api/v1/orders/{trackingCode}/pay
     * خروجی: redirect_url که اپ باید در مرورگر/WebView باز کند.
     */
    public function pay(Request $request, string $trackingCode): JsonResponse
    {
        $order = Order::where('tracking_code', strtoupper(trim($trackingCode)))->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'سفارش یافت نشد.'], 404);
        }

        if (in_array($order->status, ['cancelled', 'completed'], true)) {
            return response()->json(['success' => false, 'message' => 'این سفارش قابل پرداخت نیست.'], 422);
        }

        if ($order->payment_status === 'paid') {
            return response()->json([
                'success'        => true,
                'already_paid'   => true,
                'message'        => 'این سفارش قبلاً پرداخت شده است.',
                'tracking_code'  => $order->tracking_code,
            ]);
        }

        // امنیت: اگر لاگین است، سفارش متعلق به خودش باشد
        if ($request->user()) {
            $orderUserId = $order->customer?->user_id;
            if ($orderUserId && $orderUserId !== $request->user()->id) {
                abort(403, 'شما به این سفارش دسترسی ندارید.');
            }
        }

        $amount = (int) $order->total_amount;
        if ($amount <= 0) {
            return response()->json(['success' => false, 'message' => 'مبلغ سفارش نامعتبر است.'], 422);
        }

        $gateway = PaymentManager::driver();

        $callbackUrl = route('payment.callback', [
            'order'   => $order->tracking_code,
            'gateway' => 'zarinpal',
        ]);

        $result = $gateway->request(
            $amount,
            $callbackUrl,
            "پرداخت سفارش {$order->tracking_code}",
            ['mobile' => $order->shipping_phone]
        );

        if (!$result->success) {
            return response()->json([
                'success' => false,
                'message' => $result->message ?? 'خطا در برقراری ارتباط با درگاه پرداخت.',
            ], 502);
        }

        Payment::create([
            'order_id'         => $order->id,
            'gateway'          => 'zarinpal',
            'authority'        => $result->authority,
            'amount'           => $amount,
            'currency'         => config('payment.currency', 'IRT'),
            'status'           => 'pending',
            'gateway_response' => $result->raw,
        ]);

        return response()->json([
            'success'      => true,
            'redirect_url' => $result->redirectUrl,
            'authority'    => $result->authority,
            'tracking_code'=> $order->tracking_code,
        ]);
    }
}
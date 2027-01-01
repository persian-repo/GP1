<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /* ═══════════════════════════════════════════
       شروع پرداخت (مهمان + لاگین)
       ═══════════════════════════════════════════ */
    public function pay(Order $order)
    {
        // سفارش لغو شده یا تکمیل‌شده قابل پرداخت نیست
        if (in_array($order->status, ['cancelled', 'completed'], true)) {
            return redirect()
                ->route('payment.failed', $order->tracking_code)
                ->with('reason', 'این سفارش قابل پرداخت نیست.');
        }

        // سفارش قبلاً پرداخت‌شده → صفحه موفقیت
        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('order.success', $order->tracking_code)
                ->with('success', 'این سفارش قبلاً پرداخت شده است.');
        }

        // امنیت: سفارش متعلق به کاربر دیگری نباشد
        if (auth()->check()) {
            $orderUserId = $order->customer?->user_id;
            if ($orderUserId && $orderUserId !== auth()->id()) {
                abort(403, 'شما به این سفارش دسترسی ندارید.');
            }
        }

        $amount = (int) $order->total_amount;
        if ($amount <= 0) {
            return redirect()
                ->route('payment.failed', $order->tracking_code)
                ->with('reason', 'مبلغ سفارش نامعتبر است. لطفاً با پشتیبانی تماس بگیرید.');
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
            return redirect()
                ->route('payment.failed', $order->tracking_code)
                ->with('reason', $result->message ?? 'خطا در برقراری ارتباط با درگاه پرداخت.');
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

        return redirect()->away($result->redirectUrl);
    }

    /* ═══════════════════════════════════════════
       Callback از درگاه
       ═══════════════════════════════════════════ */
    public function callback(Request $request, Order $order)
    {
        $authority = $request->query('Authority') ?? $request->query('authority');
        $status    = $request->query('Status')    ?? $request->query('status');

        // authority نبود
        if (!$authority) {
            return redirect()
                ->route('payment.failed', $order->tracking_code)
                ->with('reason', 'پاسخ نامعتبر از درگاه پرداخت.');
        }

        $payment = Payment::where('order_id', $order->id)
            ->where('authority', $authority)
            ->latest()
            ->first();

        if (!$payment) {
            return redirect()
                ->route('payment.failed', $order->tracking_code)
                ->with('reason', 'تراکنش یافت نشد. لطفاً دوباره تلاش کنید.');
        }

        // کاربر لغو کرد یا درگاه ناموفق اعلام کرد
        if (strtoupper((string) $status) !== 'OK') {
            $payment->update(['status' => 'canceled']);

            return redirect()
                ->route('payment.failed', $order->tracking_code)
                ->with('reason', 'پرداخت توسط شما لغو شد یا درگاه آن را نپذیرفت.');
        }

        // اگر قبلاً تأیید شده → idempotent
        if ($payment->isPaid()) {
            return redirect()
                ->route('order.success', $order->tracking_code)
                ->with('success', 'پرداخت قبلاً تأیید شده است.');
        }

        // تأیید
        $gateway = PaymentManager::driver($payment->gateway);
        $result  = $gateway->verify($authority, (int) $payment->amount);

        if (!$result->success) {
            $payment->update([
                'status'           => 'failed',
                'gateway_response' => $result->raw,
            ]);

            return redirect()
                ->route('payment.failed', $order->tracking_code)
                ->with('reason', $result->message ?? 'درگاه پرداخت این تراکنش را تأیید نکرد.');
        }

        // موفق
        DB::transaction(function () use ($payment, $order, $result) {
            $payment->update([
                'status'           => 'paid',
                'ref_id'           => $result->refId,
                'gateway_response' => $result->raw,
                'paid_at'          => now(),
            ]);

            $order->update([
                'payment_status' => 'paid',
                'payment_method' => 'zarinpal',
                'status'         => 'processing',
            ]);
        });

        return redirect()
            ->route('order.success', $order->tracking_code)
            ->with('success', 'پرداخت با موفقیت انجام شد.');
    }

    /* ═══════════════════════════════════════════
       صفحه پرداخت ناموفق
       ═══════════════════════════════════════════ */
    public function failed(Request $request, Order $order)
    {
        // اگر به هر دلیلی پرداخت شده → صفحه موفقیت
        if ($order->payment_status === 'paid') {
            return redirect()->route('order.success', $order->tracking_code);
        }

        // امنیت
        if (auth()->check()) {
            $orderUserId = $order->customer?->user_id;
            if ($orderUserId && $orderUserId !== auth()->id()) {
                abort(403);
            }
        }

        $reason = session('reason', 'پرداخت شما ناموفق بود.');

        // اگر سفارش لغو شده، امکان retry نیست
        $canRetry = $order->status !== 'cancelled';

        return view('front.payment.failed', compact('order', 'reason', 'canRetry'));
    }
}
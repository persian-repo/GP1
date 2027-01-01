<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZarinpalService implements PaymentGatewayInterface
{
    protected string $merchantId;
    protected string $baseUrl;
    protected string $startPayUrl;
    protected string $currency;

    public function __construct()
    {
        $config = config('payment.zarinpal');

        $this->merchantId  = $config['merchant_id'];
        $env               = $config['sandbox'] ? 'sandbox' : 'live';
        $this->baseUrl     = $config['base_url'][$env];
        $this->startPayUrl = $config['start_pay_url'][$env];
        $this->currency    = config('payment.currency', 'IRT');
    }

    /* ═══════════════════════════════════════════
       ایجاد درخواست پرداخت
       ═══════════════════════════════════════════ */
    public function request(
        int    $amount,
        string $callbackUrl,
        string $description,
        array  $metadata = []
    ): PaymentResult {
        try {
            $response = Http::acceptJson()
                ->asJson()
                ->timeout(15)
                ->post("{$this->baseUrl}/request.json", array_filter([
                    'merchant_id'  => $this->merchantId,
                    'amount'       => $this->toRial($amount),
                    'callback_url' => $callbackUrl,
                    'description'  => $description,
                    'metadata'     => $metadata ?: null,
                ]));

            $body = $response->json() ?? [];
            $code = (int) ($body['data']['code'] ?? 0);
            $authority = $body['data']['authority'] ?? null;

            if ($response->successful() && $code === 100 && $authority) {
                return PaymentResult::ok(
                    $authority,
                    $this->startPayUrl . $authority,
                    $body
                );
            }

            Log::warning('Zarinpal request failed', [
                'status' => $response->status(),
                'body'   => $body,
            ]);

            return PaymentResult::fail(
                $this->humanError($code, $body),
                $body
            );

        } catch (\Throwable $e) {
            Log::error('Zarinpal request exception: ' . $e->getMessage());
            return PaymentResult::fail('خطا در برقراری ارتباط با درگاه پرداخت.');
        }
    }

    /* ═══════════════════════════════════════════
       تأیید پرداخت
       ═══════════════════════════════════════════ */
    public function verify(string $authority, int $amount): PaymentResult
    {
        try {
            $response = Http::acceptJson()
                ->asJson()
                ->timeout(15)
                ->post("{$this->baseUrl}/verify.json", [
                    'merchant_id' => $this->merchantId,
                    'amount'      => $this->toRial($amount),
                    'authority'   => $authority,
                ]);

            $body = $response->json() ?? [];
            $code = (int) ($body['data']['code'] ?? 0);
            $refId = $body['data']['ref_id'] ?? null;

            // 100 = موفق، 101 = قبلاً تأیید شده
            if ($response->successful() && in_array($code, [100, 101], true)) {
                return new PaymentResult(
                    true,
                    $authority,
                    null,
                    (string) $refId,
                    null,
                    $body
                );
            }

            Log::warning('Zarinpal verify failed', [
                'authority' => $authority,
                'code'      => $code,
                'body'      => $body,
            ]);

            return PaymentResult::fail(
                $this->humanError($code, $body),
                $body
            );

        } catch (\Throwable $e) {
            Log::error('Zarinpal verify exception: ' . $e->getMessage());
            return PaymentResult::fail('خطا در تأیید پرداخت.');
        }
    }

    /* ═══════════════════════════════════════════
       کمکی‌ها
       ═══════════════════════════════════════════ */

    /**
     * زرین‌پال مبلغ را به ریال می‌گیرد. اگر واحد تومان است، ×10 می‌کنیم.
     */
    protected function toRial(int $amount): int
    {
        return $this->currency === 'IRT' ? $amount * 10 : $amount;
    }

    protected function humanError(int $code, array $body = []): string
    {
        $message = $body['errors']['message'] ?? null;
        if ($message) return $message;

        return match ($code) {
            -9  => 'خطای اعتبارسنجی در داده‌های ارسالی.',
            -10 => 'کد Merchant یا IP نامعتبر است.',
            -11 => 'Merchant غیرفعال است.',
            -12 => 'تلاش‌های بیش از حد؛ بعداً امتحان کنید.',
            -15 => 'پذیرنده در حالت تعلیق است.',
            -16 => 'سطح تأیید پذیرنده پایین‌تر از سطح نقره‌ای است.',
            -17 => 'محدودیت درگاه برای این تراکنش.',
            -30 => 'پذیرنده اجازه دسترسی به این سرویس را ندارد.',
            -31 => 'حساب بانکی تسویه‌شده نامعتبر است.',
            -32 => 'مبلغ تراکنش از سقف مجاز بیشتر است.',
            -33 => 'مبلغ تراکنش از حداقل مجاز کمتر است.',
            -34 => 'سقف تقسیم تراکنش از نظر تعداد یا مبلغ رعایت نشده.',
            -40 => 'پارامتر اضافی غیرمجاز ارسال شده.',
            -50 => 'مبلغ پرداخت‌شده با مبلغ ارسالی در verify مطابقت ندارد.',
            -51 => 'پرداخت ناموفق بود.',
            -52 => 'خطای غیرمنتظره در سرور درگاه.',
            -53 => 'تراکنش متعلق به این پذیرنده نیست.',
            -54 => 'authority نامعتبر است.',
            101 => 'تراکنش قبلاً تأیید شده است.',
            default => "خطای نامشخص درگاه (کد: {$code}).",
        };
    }
}
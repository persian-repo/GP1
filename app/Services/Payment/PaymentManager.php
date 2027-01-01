<?php

namespace App\Services\Payment;

use InvalidArgumentException;

class PaymentManager
{
    public static function driver(?string $name = null): PaymentGatewayInterface
    {
        $name ??= config('payment.default', 'zarinpal');

        return match ($name) {
            'zarinpal' => app(ZarinpalService::class),
            default    => throw new InvalidArgumentException("پرداخت‌یار «{$name}» پشتیبانی نمی‌شود."),
        };
    }
}
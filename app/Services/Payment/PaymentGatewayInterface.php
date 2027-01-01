<?php

namespace App\Services\Payment;

interface PaymentGatewayInterface
{
    /**
     * ایجاد درخواست پرداخت و بازگشت URL درگاه
     */
    public function request(
        int    $amount,
        string $callbackUrl,
        string $description,
        array  $metadata = []
    ): PaymentResult;

    /**
     * تأیید پرداخت پس از بازگشت از درگاه
     */
    public function verify(string $authority, int $amount): PaymentResult;
}
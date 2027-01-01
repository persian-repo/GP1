<?php

namespace App\Services\Payment;

class PaymentResult
{
    public function __construct(
        public bool   $success,
        public ?string $authority = null,
        public ?string $redirectUrl = null,
        public ?string $refId = null,
        public ?string $message = null,
        public ?array  $raw = null,
    ) {}

    public static function ok(?string $authority, ?string $redirectUrl, ?array $raw = null): self
    {
        return new self(true, $authority, $redirectUrl, null, null, $raw);
    }

    public static function fail(?string $message, ?array $raw = null): self
    {
        return new self(false, null, null, null, $message, $raw);
    }
}
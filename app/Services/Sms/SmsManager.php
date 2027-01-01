<?php

namespace App\Services\Sms;

class SmsManager
{
    public static function driver(): SmsSenderInterface
    {
        return match (config('sms.default')) {
            'kavenegar' => app(KavenegarSender::class),
            'log', null => app(LogSender::class),
            default     => throw new \InvalidArgumentException('SMS driver نامعتبر است.'),
        };
    }
}
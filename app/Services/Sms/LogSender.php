<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

class LogSender implements SmsSenderInterface
{
    public function send(string $phone, string $message): bool
    {
        Log::channel(config('sms.drivers.log.channel', 'stack'))
            ->info("[SMS] to {$phone}: {$message}");
        return true;
    }
}
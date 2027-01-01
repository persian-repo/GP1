<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KavenegarSender implements SmsSenderInterface
{
    public function send(string $phone, string $message): bool
    {
        $key      = config('sms.drivers.kavenegar.api_key');
        $sender   = config('sms.drivers.kavenegar.sender');
        $template = config('sms.drivers.kavenegar.template');

        if (!$key) {
            Log::error('Kavenegar API key missing');
            return false;
        }

        try {
            // اگر template تنظیم شده → verify/lookup (سریع‌تر، بدون محدودیت ساعات)
            if ($template) {
                $code = preg_match('/\d{4,6}/', $message, $m) ? $m[0] : null;
                if (!$code) return false;

                $res = Http::timeout(10)->get(
                    "https://api.kavenegar.com/v1/{$key}/verify/lookup.json",
                    [
                        'receptor' => $phone,
                        'token'    => $code,
                        'template' => $template,
                    ]
                );
            } else {
                $res = Http::timeout(10)->get(
                    "https://api.kavenegar.com/v1/{$key}/sms/send.json",
                    [
                        'receptor' => $phone,
                        'sender'   => $sender,
                        'message'  => $message,
                    ]
                );
            }

            if ($res->failed() || $res->json('return.status') !== 200) {
                Log::warning('Kavenegar send failed', ['body' => $res->json()]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Kavenegar exception: ' . $e->getMessage());
            return false;
        }
    }
}
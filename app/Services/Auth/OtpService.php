<?php

namespace App\Services\Auth;

use App\Models\OtpCode;
use App\Services\Sms\SmsManager;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class OtpService
{
    /**
     * نرمال‌سازی شماره تلفن ایرانی
     */
    public function normalizePhone(string $phone): ?string
    {
        // تبدیل ارقام فارسی/عربی به انگلیسی
        $phone = strtr($phone, [
            '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4',
            '۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
            '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4',
            '٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9',
        ]);

        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0098')) $phone = substr($phone, 4);
        elseif (str_starts_with($phone, '98')) $phone = substr($phone, 2);
        if (str_starts_with($phone, '9') && strlen($phone) === 10) $phone = '0' . $phone;

        return preg_match('/^09\d{9}$/', $phone) ? $phone : null;
    }

    /**
     * ارسال کد به شماره تلفن
     */
    public function send(string $phone, ?string $ip = null): array
    {
        // Rate limits
        $phoneKey = 'otp:phone:' . $phone;
        $ipKey    = 'otp:ip:' . ($ip ?? 'unknown');
        $maxPhone = (int) config('sms.otp.send_per_phone_per_hour', 3);
        $maxIp    = (int) config('sms.otp.send_per_ip_per_hour', 10);

        if (RateLimiter::tooManyAttempts($phoneKey, $maxPhone)) {
            $seconds = RateLimiter::availableIn($phoneKey);
            return ['ok' => false, 'message' => "تعداد درخواست‌ها زیاد است. {$seconds} ثانیه دیگر تلاش کنید."];
        }
        if (RateLimiter::tooManyAttempts($ipKey, $maxIp)) {
            return ['ok' => false, 'message' => 'درخواست‌های شما بیش از حد مجاز است. لطفاً بعداً تلاش کنید.'];
        }

        $code = $this->generateCode();

        OtpCode::create([
            'phone'      => $phone,
            'code'       => $code,
            'attempts'   => 0,
            'expires_at' => now()->addMinutes((int) config('sms.otp.ttl_minutes', 2)),
            'ip'         => $ip,
        ]);

        RateLimiter::hit($phoneKey, 3600);
        RateLimiter::hit($ipKey,    3600);

        $message = "کد ورود شما: {$code}";
        $sent = SmsManager::driver()->send($phone, $message);

        if (!$sent) {
            return ['ok' => false, 'message' => 'ارسال پیامک ناموفق بود. لطفاً دوباره تلاش کنید.'];
        }

        return [
            'ok'    => true,
            'phone' => $phone,
        ];
    }

    /**
     * تأیید کد
     */
    public function verify(string $phone, string $code): array
    {
        $record = OtpCode::where('phone', $phone)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (!$record) {
            return ['ok' => false, 'message' => 'کدی برای این شماره ثبت نشده است.'];
        }

        if ($record->expires_at->isPast()) {
            return ['ok' => false, 'message' => 'کد منقضی شده است. لطفاً کد جدید دریافت کنید.'];
        }

        $max = (int) config('sms.otp.max_attempts', 5);
        if ($record->attempts >= $max) {
            return ['ok' => false, 'message' => 'تعداد تلاش‌های ناموفق زیاد است. کد جدید دریافت کنید.'];
        }

        if (!hash_equals($record->code, $code)) {
            $record->increment('attempts');
            $remaining = max(0, $max - $record->attempts);
            return [
                'ok'      => false,
                'message' => "کد وارد شده نامعتبر است. {$remaining} تلاش دیگر باقی مانده.",
            ];
        }

        $record->update(['used_at' => now()]);

        return ['ok' => true, 'phone' => $phone];
    }

    protected function generateCode(): string
    {
        $length = (int) config('sms.otp.length', 5);
        return str_pad((string) random_int(0, 10 ** $length - 1), $length, '0', STR_PAD_LEFT);
    }
}
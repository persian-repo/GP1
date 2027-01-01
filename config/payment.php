<?php

return [

    /*
    |--------------------------------------------------------------------------
    | درگاه پیش‌فرض
    |--------------------------------------------------------------------------
    */
    'default' => env('PAYMENT_DRIVER', 'zarinpal'),

    /*
    |--------------------------------------------------------------------------
    | تنظیمات زرین‌پال
    |--------------------------------------------------------------------------
    | در سندباکس: merchant_id می‌تواند هر UUID دلخواه ۳۶ کاراکتری باشد.
    | در پروداکشن: UUID واقعی از پنل زرین‌پال.
    */
    'zarinpal' => [
        'merchant_id' => env('ZARINPAL_MERCHANT_ID'),
        'sandbox'     => env('ZARINPAL_SANDBOX', true),

        'base_url' => [
            'sandbox' => 'https://sandbox.zarinpal.com/pg/v4/payment',
            'live'    => 'https://payment.zarinpal.com/pg/v4/payment',
        ],

        'start_pay_url' => [
            'sandbox' => 'https://sandbox.zarinpal.com/pg/StartPay/',
            'live'    => 'https://payment.zarinpal.com/pg/StartPay/',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | واحد پول
    |--------------------------------------------------------------------------
    */
    'currency' => env('PAYMENT_CURRENCY', 'IRT'), // IRT = تومان، IRR = ریال

];
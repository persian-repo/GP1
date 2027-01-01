<?php

return [

    /*
    |--------------------------------------------------------------------------
    | تنظیمات گروه‌بندی شده
    |--------------------------------------------------------------------------
    |
    | هر گروه شامل چند فیلد است. هر فیلد:
    |   label      => برچسب فارسی
    |   type       => string | text | number | bool | color | select | image | password
    |   default    => مقدار پیش‌فرض
    |   hint       => توضیح کوتاه
    |   options    => (برای select) آرایه value => label
    |   config_key => (اختیاری) کلید config که با این تنظیم override می‌شود
    |   rules      => (اختیاری) قواعد اعتبارسنجی اضافه
    |
    */

    'groups' => [

        /* ──────────────── عمومی ──────────────── */
        'general' => [
            'label' => 'عمومی',
            'order' => 1,
            'fields' => [
                'site_name' => [
                    'label'   => 'نام سایت',
                    'type'    => 'string',
                    'default' => 'جی پرایم',
                    'config_key' => 'app.name',
                ],
                'site_tagline' => [
                    'label'   => 'شعار سایت',
                    'type'    => 'string',
                    'default' => 'فروشگاه آنلاین',
                ],
                'site_logo' => [
                    'label' => 'لوگو',
                    'type'  => 'image',
                ],
                'site_favicon' => [
                    'label' => 'فاویکون',
                    'type'  => 'image',
                ],
            ],
        ],

        /* ──────────────── ارتباط با ما ──────────────── */
        'contact' => [
            'label' => 'ارتباط با ما',
            'order' => 2,
            'fields' => [
                'contact_phone' => [
                    'label'   => 'شماره تماس',
                    'type'    => 'string',
                    'default' => '0911 234 5678',
                ],
                'contact_email' => [
                    'label'   => 'ایمیل',
                    'type'    => 'string',
                    'default' => 'support@gprime.ir',
                ],
                'contact_address' => [
                    'label'   => 'آدرس',
                    'type'    => 'text',
                    'default' => '',
                ],
            ],
        ],

        /* ──────────────── ارسال ──────────────── */
        'shipping' => [
            'label' => 'ارسال و لجستیک',
            'order' => 3,
            'fields' => [
                'shipping.warehouse_latitude' => [
                    'label'      => 'عرض جغرافیایی انبار',
                    'type'       => 'number',
                    'default'    => 35.7,
                    'hint'       => 'مختصات GPS انبار — برای محاسبه فاصله استفاده می‌شود',
                    'config_key' => 'shipping.warehouse.latitude',
                    'rules'      => ['numeric', 'between:-90,90'],
                ],
                'shipping.warehouse_longitude' => [
                    'label'      => 'طول جغرافیایی انبار',
                    'type'       => 'number',
                    'default'    => 51.34,
                    'config_key' => 'shipping.warehouse.longitude',
                    'rules'      => ['numeric', 'between:-180,180'],
                ],
                'shipping.vehicle_type' => [
                    'label'      => 'نوع خودرو',
                    'type'       => 'select',
                    'default'    => 'car',
                    'options'    => ['car' => 'سواری', 'motorcycle' => 'موتور'],
                    'config_key' => 'shipping.vehicle.type',
                ],
                'shipping.intra_base_fee' => [
                    'label'      => 'هزینه پایه درون‌شهری (تومان)',
                    'type'       => 'number',
                    'default'    => 80000,
                    'config_key' => 'shipping.intra_city.base_fee',
                ],
                'shipping.intra_per_km' => [
                    'label'      => 'نرخ هر کیلومتر درون‌شهری (تومان)',
                    'type'       => 'number',
                    'default'    => 12000,
                    'config_key' => 'shipping.intra_city.per_km',
                ],
                'shipping.intra_max_km' => [
                    'label'      => 'حداکثر فاصله درون‌شهری (کیلومتر)',
                    'type'       => 'number',
                    'default'    => 30,
                    'config_key' => 'shipping.intra_city.max_km',
                ],
                'shipping.intra_max_cost' => [
                    'label'      => 'سقف هزینه درون‌شهری (تومان)',
                    'type'       => 'number',
                    'default'    => 400000,
                    'config_key' => 'shipping.intra_city.max_cost',
                ],
                'shipping.post_base_fee' => [
                    'label'      => 'هزینه پایه پست (تومان)',
                    'type'       => 'number',
                    'default'    => 60000,
                    'config_key' => 'shipping.inter_city.base_fee',
                ],
                'shipping.post_base_weight' => [
                    'label'      => 'وزن پایه پست (گرم)',
                    'type'       => 'number',
                    'default'    => 500,
                    'config_key' => 'shipping.inter_city.base_weight_g',
                ],
                'shipping.post_per_kg_fee' => [
                    'label'      => 'نرخ هر کیلوی اضافه پست (تومان)',
                    'type'       => 'number',
                    'default'    => 25000,
                    'config_key' => 'shipping.inter_city.per_kg_fee',
                ],
                'shipping.post_max_cost' => [
                    'label'      => 'سقف هزینه پست (تومان)',
                    'type'       => 'number',
                    'default'    => 400000,
                    'config_key' => 'shipping.inter_city.max_cost',
                ],
                'shipping.fallback_cost' => [
                    'label'      => 'هزینه پیش‌فرض در صورت خطای محاسبه',
                    'type'       => 'number',
                    'default'    => 50000,
                    'config_key' => 'shipping.fallback_cost',
                ],
            ],
        ],

        /* ──────────────── پرداخت ──────────────── */
        'payment' => [
            'label' => 'درگاه پرداخت',
            'order' => 4,
            'fields' => [
                'payment.zarinpal_merchant_id' => [
                    'label'      => 'Merchant ID زرین‌پال',
                    'type'       => 'string',
                    'default'    => '',
                    'hint'       => 'UUID ۳۶ کاراکتری از پنل زرین‌پال',
                    'config_key' => 'payment.zarinpal.merchant_id',
                ],
                'payment.zarinpal_sandbox' => [
                    'label'      => 'حالت آزمایشی (Sandbox)',
                    'type'       => 'bool',
                    'default'    => true,
                    'hint'       => 'روشن باشد → تراکنش‌های تستی بدون پول واقعی',
                    'config_key' => 'payment.zarinpal.sandbox',
                ],
                'payment.currency' => [
                    'label'      => 'واحد پول',
                    'type'       => 'select',
                    'default'    => 'IRT',
                    'options'    => ['IRT' => 'تومان', 'IRR' => 'ریال'],
                    'config_key' => 'payment.currency',
                ],
            ],
        ],

        /* ──────────────── پیامک ──────────────── */
        'sms' => [
            'label' => 'پیامک و OTP',
            'order' => 5,
            'fields' => [
                'sms.driver' => [
                    'label'      => 'سرویس‌دهنده پیامک',
                    'type'       => 'select',
                    'default'    => 'log',
                    'options'    => ['log' => 'فقط لاگ (تستی)', 'kavenegar' => 'کاوه‌نگار'],
                    'config_key' => 'sms.default',
                ],
                'sms.kavenegar_api_key' => [
                    'label'      => 'کلید API کاوه‌نگار',
                    'type'       => 'password',
                    'default'    => '',
                    'config_key' => 'sms.drivers.kavenegar.api_key',
                ],
                'sms.kavenegar_sender' => [
                    'label'      => 'شماره فرستنده کاوه‌نگار',
                    'type'       => 'string',
                    'default'    => '',
                    'config_key' => 'sms.drivers.kavenegar.sender',
                ],
                'sms.kavenegar_template' => [
                    'label'      => 'قالب verify کاوه‌نگار',
                    'type'       => 'string',
                    'default'    => '',
                    'hint'       => 'مثلاً verify-otp — اگر پر بود از verify/lookup استفاده می‌شود',
                    'config_key' => 'sms.drivers.kavenegar.template',
                ],
                'sms.otp_length' => [
                    'label'      => 'طول کد OTP',
                    'type'       => 'number',
                    'default'    => 5,
                    'config_key' => 'sms.otp.length',
                ],
                'sms.otp_ttl_minutes' => [
                    'label'      => 'مدت اعتبار OTP (دقیقه)',
                    'type'       => 'number',
                    'default'    => 2,
                    'config_key' => 'sms.otp.ttl_minutes',
                ],
            ],
        ],

        /* ──────────────── نقشه ──────────────── */
        'maps' => [
            'label' => 'نقشه',
            'order' => 6,
            'fields' => [
                'maps.neshan_api_key' => [
                    'label'      => 'کلید API نشان',
                    'type'       => 'password',
                    'default'    => '',
                    'hint'       => 'برای محاسبه فاصله (Distance Matrix)',
                    'config_key' => 'services.neshan.key',
                ],
            ],
        ],

        /* ──────────────── ظاهر ──────────────── */
        'theme' => [
            'label' => 'ظاهر سایت',
            'order' => 7,
            'fields' => [
                'theme.accent_color' => [
                    'label'   => 'رنگ اصلی',
                    'type'    => 'color',
                    'default' => '#176B75',
                ],
                'theme.accent_dark' => [
                    'label'   => 'رنگ اصلی تیره',
                    'type'    => 'color',
                    'default' => '#104A52',
                ],
                'theme.accent_light' => [
                    'label'   => 'رنگ اصلی روشن',
                    'type'    => 'color',
                    'default' => '#258B91',
                ],
                'theme.radius' => [
                    'label'   => 'گردی گوشه‌ها',
                    'type'    => 'select',
                    'default' => '6px',
                    'options' => [
                        '0px' => 'تیز',
                        '4px' => 'کم',
                        '6px' => 'متوسط',
                        '8px' => 'زیاد',
                        '12px' => 'گرد',
                    ],
                ],
                'theme.button_style' => [
                    'label'   => 'طرح دکمه‌های اصلی',
                    'type'    => 'select',
                    'default' => 'solid',
                    'options' => [
                        'solid'   => 'پر (Solid)',
                        'outline' => 'خط‌دار (Outline)',
                        'soft'    => 'ملایم (Soft)',
                    ],
                ],
            ],
        ],

        /* ──────────────── سئو ──────────────── */
        'seo' => [
            'label' => 'سئو',
            'order' => 8,
            'fields' => [
                'seo.meta_title' => [
                    'label' => 'عنوان پیش‌فرض صفحه',
                    'type'  => 'string',
                ],
                'seo.meta_description' => [
                    'label' => 'توضیحات متا',
                    'type'  => 'text',
                ],
                'seo.og_image' => [
                    'label' => 'تصویر اشتراک‌گذاری (OG Image)',
                    'type'  => 'image',
                ],
            ],
        ],

    ],

];
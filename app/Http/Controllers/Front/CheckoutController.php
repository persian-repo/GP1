<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Shipping\ShippingCostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cart
    ) {}

    public function index()
    {
        $items = $this->cart->items();

        if (empty($items)) {
            return redirect()->route('cart.index')
                ->with('error', 'سبد خرید خالی است');
        }

        $subtotal = $this->cart->total();
        $shipping = 0;
        $discount = 0;
        $total    = $subtotal + $shipping - $discount;

        /*
        |--------------------------------------------------------------------------
        | pre-fill از آخرین سفارش کاربر (اگر لاگین است)
        |--------------------------------------------------------------------------
        */
        $lastOrder = null;
        if (auth()->check()) {
            $customerId = auth()->user()->customer?->id;

            if ($customerId) {
                $lastOrder = Order::where('customer_id', $customerId)
                    ->whereNotNull('shipping_address_line1')
                    ->latest()
                    ->first();
            }
        }

        return view('front.checkout.index', compact(
            'items', 'subtotal', 'shipping', 'discount', 'total', 'lastOrder'
        ));
    }

    /**
     * استعلام هزینه ارسال (AJAX — در مرحله ۳ ویزارد)
     */
    public function shippingEstimate(Request $request)
    {
        $data = $request->validate([
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        return response()->json(
            app(ShippingCostService::class)->calculate(
                (float) $data['latitude'],
                (float) $data['longitude']
            )
        );
    }

    public function store(Request $request)
    {
        $items = $this->cart->items();

        if (empty($items)) {
            return redirect()->route('cart.index')
                ->with('error', 'سبد خرید خالی است.');
        }

        /*
         * اعتبارسنجی همگام با فرم چندمرحله‌ای:
         *  - ۴ فیلد ضروری: نام، تلفن، کد پستی، آدرس
         *  - country همیشه ایران (از hidden field)
         *  - latitude/longitude از نقشه Leaflet (اختیاری، ولی برای محاسبه هزینه ارسال توصیه می‌شود)
         */
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'string', 'min:10', 'max:20', 'regex:/^[\d+\-\s()]+$/'],
            'postal_code'    => ['required', 'string', 'digits:10'],
            'address_line1'  => ['required', 'string', 'max:500'],
            'address_line2'  => ['nullable', 'string', 'max:500'],
            'country'        => ['nullable', 'string', 'max:120'],
            'latitude'       => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'      => ['nullable', 'numeric', 'between:-180,180'],
        ], [
            'phone.regex'        => 'شماره تماس فقط می‌تواند شامل اعداد، +، -، فاصله و پرانتز باشد.',
            'phone.min'          => 'شماره تماس معتبر نیست.',
            'postal_code.digits' => 'کد پستی باید دقیقاً ۱۰ رقم باشد.',
            'latitude.between'   => 'عرض جغرافیایی نامعتبر است.',
            'longitude.between'  => 'طول جغرافیایی نامعتبر است.',
        ]);

        // ═══ هزینه ارسال را بیرون از تراکنش محاسبه می‌کنیم ═══
        // دلیل: فراخوانی API خارجی ممکن است چند ثانیه طول بکشد؛
        // نگه داشتن قفل رکورد محصولات در این مدت توصیه نمی‌شود.
        $shippingResult = $this->resolveShippingCost($data);

        return DB::transaction(function () use ($data, $items, $shippingResult) {

            // ۱. کاربر (مهمان یا لاگین‌شده)
            $user = auth()->user();
            if (!$user) {
                $user = User::firstOrCreate(
                    ['phone' => $data['phone']],
                    [
                        'name'     => $data['recipient_name'],
                        'password' => Hash::make(Str::random(32)),
                    ]
                );
            }

            // ۲. Customer
            $customer = Customer::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'phone'     => $data['phone'],
                    'is_active' => true,
                ]
            );

            // ۳. اعتبارسنجی موجودی و محاسبه جمع اقلام
            $subtotal = 0;
            $products = [];

            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);

                if (!$product || !$product->is_available || !$product->hasStock($item['qty'])) {
                    throw new \RuntimeException(
                        $product
                            ? "موجودی محصول «{$product->title}» کافی نیست."
                            : "محصولی از سبد شما حذف شده است. لطفاً سبد را بررسی کنید."
                    );
                }

                $subtotal += $product->price * $item['qty'];
                $products[$item['product_id']] = $product;
            }

            // ۴. مبلغ نهایی
            $shippingCost = $shippingResult['cost'];
            $discount     = 0;
            $total        = $subtotal + $shippingCost - $discount;

            // ۵. ایجاد سفارش (هزینه ارسال تثبیت می‌شود)
            $order = Order::create([
                'customer_id'          => $customer->id,
                'tracking_code'        => Order::generateTrackingCode(),
                'subtotal'             => $subtotal,
                'shipping_cost'        => $shippingCost,
                'shipping_distance_km' => $shippingResult['distance_km'],
                'shipping_type'        => $shippingResult['type'],
                'total_amount'         => $total,
                'status'               => 'pending',
                'payment_status'       => 'unpaid',

                // آدرس — ۴ فیلد ضروری
                'shipping_recipient_name' => $data['recipient_name'],
                'shipping_phone'          => $data['phone'],
                'shipping_address_line1'  => $data['address_line1'],
                'shipping_address_line2'  => $data['address_line2'] ?? null,
                'shipping_postal_code'    => $data['postal_code'],

                // کشور همیشه ایران
                'shipping_country'        => $data['country'] ?? 'ایران',

                // استان/شهر از فرم حذف شدند — با reverse geocoding در آینده پر می‌شوند
                'shipping_state'          => null,
                'shipping_city'           => null,

                // مختصات نقشه
                'shipping_latitude'       => $data['latitude'] ?? null,
                'shipping_longitude'      => $data['longitude'] ?? null,
            ]);

            // ۶. آیتم‌ها و کاهش موجودی
            foreach ($items as $item) {
                $product = $products[$item['product_id']];

                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $product->id,
                    'product_title' => $product->title,
                    'product_sku'   => $product->sku,
                    'quantity'      => $item['qty'],
                    'unit_price'    => $product->price,
                    'cost_price'    => $product->cost ?? 0,
                    'total_price'   => $product->price * $item['qty'],
                ]);

                if (!$product->decreaseStock($item['qty'])) {
                    throw new \RuntimeException("موجودی {$product->title} کافی نیست.");
                }
            }

            // ۷. KPI مشتری
            $customer->increment('total_orders');
            $customer->increment('total_spent', $total);
            $customer->update([
                'last_purchase_at'  => now(),
                'first_purchase_at' => $customer->first_purchase_at ?? now(),
            ]);

            $this->cart->clear();

            return redirect()
                ->route('payment.pay', $order)
                ->with('success', 'سفارش ثبت شد. در حال انتقال به درگاه پرداخت...');
        });
    }

    /**
     * تعیین هزینه ارسال بر اساس مختصات
     * - اگر مختصات نبود → هزینه پیش‌فرض از کانفیگ
     * - در غیر این صورت → ShippingCostService
     */
    protected function resolveShippingCost(array $data): array
    {
        if (empty($data['latitude']) || empty($data['longitude'])) {
            return [
                'cost'         => (int) config('shipping.fallback_cost', 50000),
                'distance_km'  => null,
                'duration_min' => null,
                'type'         => 'fallback',
                'breakdown'    => [],
                'error'        => true,
            ];
        }

        return app(ShippingCostService::class)->calculate(
            (float) $data['latitude'],
            (float) $data['longitude']
        );
    }
}
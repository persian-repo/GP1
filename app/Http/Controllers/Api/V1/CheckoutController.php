<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\OrderResource;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\Shipping\ShippingCostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /** پیش‌نمایش checkout — items را اپ می‌فرستد */
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items'          => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.qty'        => ['required', 'integer', 'min:1'],
        ]);

        $subtotal = 0;
        $items = [];
        foreach ($data['items'] as $it) {
            $product = Product::find($it['product_id']);
            if (!$product) continue;
            $line = (int) $product->price * (int) $it['qty'];
            $subtotal += $line;
            $items[] = [
                'product_id' => $product->id,
                'title'      => $product->title,
                'price'      => (int) $product->price,
                'qty'        => (int) $it['qty'],
                'line_total' => $line,
                'stock'      => (int) $product->stock,
            ];
        }

        $lastOrder = null;
        $customerId = $request->user()?->customer?->id;
        if ($customerId) {
            $lastOrder = Order::where('customer_id', $customerId)
                ->whereNotNull('shipping_address_line1')
                ->latest()
                ->first([
                    'shipping_recipient_name', 'shipping_phone',
                    'shipping_address_line1', 'shipping_address_line2',
                    'shipping_postal_code', 'shipping_country',
                ]);
        }

        return response()->json([
            'success'            => true,
            'items'              => $items,
            'subtotal'           => $subtotal,
            'shipping'           => 0,
            'discount'           => 0,
            'total'              => $subtotal,
            'last_order_address' => $lastOrder,
        ]);
    }

    public function shippingEstimate(Request $request): JsonResponse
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

    /** ثبت سفارش */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items'               => ['required', 'array', 'min:1'],
            'items.*.product_id'  => ['required', 'integer', 'exists:products,id'],
            'items.*.qty'         => ['required', 'integer', 'min:1'],

            'recipient_name' => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'string', 'min:10', 'max:20', 'regex:/^[\d+\-\s()]+$/'],
            'postal_code'    => ['required', 'string', 'digits:10'],
            'address_line1'  => ['required', 'string', 'max:500'],
            'address_line2'  => ['nullable', 'string', 'max:500'],
            'country'        => ['nullable', 'string', 'max:120'],
            'latitude'       => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'      => ['nullable', 'numeric', 'between:-180,180'],
        ], [
            'phone.regex'        => 'شماره تماس معتبر نیست.',
            'postal_code.digits' => 'کد پستی باید دقیقاً ۱۰ رقم باشد.',
            'items.required'     => 'سبد خرید خالی است.',
        ]);

        $shippingResult = $this->resolveShippingCost($data);

        try {
            $order = DB::transaction(function () use ($data, $request, $shippingResult) {

                $user = $request->user();
                if (!$user) {
                    $user = User::firstOrCreate(
                        ['phone' => $data['phone']],
                        [
                            'name'     => $data['recipient_name'],
                            'password' => Hash::make(Str::random(32)),
                        ]
                    );
                }

                $customer = Customer::firstOrCreate(
                    ['user_id' => $user->id],
                    ['phone' => $data['phone'], 'is_active' => true]
                );

                $subtotal = 0;
                $products = [];

                foreach ($data['items'] as $it) {
                    $product = Product::lockForUpdate()->find($it['product_id']);

                    if (!$product || !$product->is_available || !$product->hasStock($it['qty'])) {
                        throw new \RuntimeException(
                            $product
                                ? "موجودی محصول «{$product->title}» کافی نیست."
                                : "محصولی از سبد شما حذف شده است."
                        );
                    }

                    $subtotal += $product->price * $it['qty'];
                    $products[$it['product_id']] = $product;
                }

                $shippingCost = $shippingResult['cost'];
                $total = $subtotal + $shippingCost;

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
                    'shipping_recipient_name' => $data['recipient_name'],
                    'shipping_phone'          => $data['phone'],
                    'shipping_address_line1'  => $data['address_line1'],
                    'shipping_address_line2'  => $data['address_line2'] ?? null,
                    'shipping_postal_code'    => $data['postal_code'],
                    'shipping_country'        => $data['country'] ?? 'ایران',
                    'shipping_state'          => null,
                    'shipping_city'           => null,
                    'shipping_latitude'       => $data['latitude'] ?? null,
                    'shipping_longitude'      => $data['longitude'] ?? null,
                ]);

                foreach ($data['items'] as $it) {
                    $product = $products[$it['product_id']];

                    OrderItem::create([
                        'order_id'      => $order->id,
                        'product_id'    => $product->id,
                        'product_title' => $product->title,
                        'product_sku'   => $product->sku,
                        'quantity'      => $it['qty'],
                        'unit_price'    => $product->price,
                        'cost_price'    => $product->cost ?? 0,
                        'total_price'   => $product->price * $it['qty'],
                    ]);

                    if (!$product->decreaseStock($it['qty'])) {
                        throw new \RuntimeException("موجودی {$product->title} کافی نیست.");
                    }
                }

                $customer->increment('total_orders');
                $customer->increment('total_spent', $total);
                $customer->update([
                    'last_purchase_at'  => now(),
                    'first_purchase_at' => $customer->first_purchase_at ?? now(),
                ]);

                return $order;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        $order->load(['items.product.images', 'warehouse']);

        return response()->json([
            'success' => true,
            'message' => 'سفارش ثبت شد.',
            'data'    => new OrderResource($order),
        ], 201);
    }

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
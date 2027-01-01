<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\OrderResource;
use App\Http\Resources\V1\UserResource;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();
        $customerId = $user->customer?->id;

        $totalOrders = $customerId
            ? Order::where('customer_id', $customerId)->count()
            : 0;

        $totalSpent = $customerId
            ? (int) Order::where('customer_id', $customerId)
                ->where('payment_status', 'paid')
                ->sum('total_amount')
            : 0;

        $openTickets = Ticket::where('user_id', $user->id)
            ->whereIn('status', ['open', 'pending'])
            ->count();

        $recentOrders = $customerId
            ? Order::with(['items.product.images', 'warehouse'])
                ->where('customer_id', $customerId)
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        return response()->json([
            'success' => true,
            'user'    => new UserResource($user),
            'stats'   => [
                'total_orders' => $totalOrders,
                'total_spent'  => $totalSpent,
                'open_tickets' => $openTickets,
            ],
            'recent_orders' => OrderResource::collection($recentOrders)->resolve(),
        ]);
    }

    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'user'    => new UserResource($request->user()),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'  => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $request->user()->id],
        ], [
            'email.unique' => 'این ایمیل قبلاً ثبت شده است.',
        ]);

        $request->user()->update($data);

        return response()->json([
            'success' => true,
            'message' => 'اطلاعات شما به‌روزرسانی شد.',
            'user'    => new UserResource($request->user()->fresh()),
        ]);
    }

    public function orders(Request $request): JsonResponse
    {
        $customerId = $request->user()->customer?->id;

        $orders = $customerId
            ? Order::with(['items.product.images', 'warehouse'])
                ->where('customer_id', $customerId)
                ->latest()
                ->paginate(10)
            : Order::whereRaw('1=0')->paginate(10);

        return response()->json([
            'success'    => true,
            'data'       => OrderResource::collection($orders->items())->resolve(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page'    => $orders->lastPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
                'has_more'     => $orders->hasMorePages(),
            ],
        ]);
    }
}
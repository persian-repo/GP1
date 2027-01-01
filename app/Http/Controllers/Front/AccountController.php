<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /* ─── داشبورد ─── */
    public function dashboard()
    {
        $user = auth()->user();

        $customerId = $user->customer?->id;

        $totalOrders = $customerId
            ? Order::where('customer_id', $customerId)->count()
            : 0;

        $totalSpent = $customerId
            ? Order::where('customer_id', $customerId)
                ->where('payment_status', 'paid')
                ->sum('total_amount')
            : 0;

        $openTickets = Ticket::where('user_id', $user->id)
            ->whereIn('status', ['open', 'pending'])
            ->count();

        $recentOrders = $customerId
            ? Order::where('customer_id', $customerId)
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        return view('front.account.dashboard', compact(
            'user',
            'totalOrders',
            'totalSpent',
            'openTickets',
            'recentOrders'
        ));
    }

    /* ─── ویرایش پروفایل ─── */
    public function editProfile()
    {
        return view('front.account.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'  => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
        ], [
            'email.unique' => 'این ایمیل قبلاً ثبت شده است.',
        ]);

        auth()->user()->update($data);

        return back()->with('success', 'اطلاعات شما به‌روزرسانی شد.');
    }

    /* ─── سفارش‌ها ─── */
    public function orders()
    {
        $customerId = auth()->user()->customer?->id;

        $orders = $customerId
            ? Order::where('customer_id', $customerId)
                ->latest()
                ->paginate(10)
            : Order::whereRaw('1=0')->paginate(10);

        return view('front.account.orders', compact('orders'));
    }
}
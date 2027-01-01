<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today     = Carbon::today();
        $yesterday = Carbon::yesterday();

        // ─── محصولات فعال ───
        $activeProducts = Product::where('is_active', true)->count();
        $totalProducts  = Product::count();

        // ─── سفارش‌های امروز ───
        $todayOrders = Order::whereDate('created_at', $today)->count();

        $pendingPaymentOrders = Order::whereIn('payment_status', ['pending', 'unpaid'])
            ->count();

        // ─── نظرات جدید ───
        $newComments = Comment::whereDate('created_at', $today)->count();
        $unapprovedComments = Comment::where('approved', false)->count();

        // ─── درآمد امروز ───
        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $yesterdayRevenue = Order::whereDate('created_at', $yesterday)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $revenueChange = $yesterdayRevenue > 0
            ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100)
            : null;

        // ─── آخرین سفارش‌ها ───
        $recentOrders = Order::with('customer.user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'activeProducts',
            'totalProducts',
            'todayOrders',
            'pendingPaymentOrders',
            'newComments',
            'unapprovedComments',
            'todayRevenue',
            'revenueChange',
            'recentOrders',
        ));
    }
}
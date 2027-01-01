<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $query = Warehouse::query()
            ->withCount('orders');

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Active Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('is_active')) {
            $query->where(
                'is_active',
                $request->boolean('is_active')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        $sort = $request->get('sort', 'latest');

        match ($sort) {
            'oldest' => $query->oldest('id'),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            'city_asc' => $query->orderBy('city'),
            'city_desc' => $query->orderByDesc('city'),
            default => $query->latest('id'),
        };

        $warehouses = $query
            ->paginate(20)
            ->withQueryString();

        return view('admin.warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        return view('admin.warehouses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'unique:warehouses,code',
            ],

            'city' => [
                'nullable',
                'string',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'is_active' => [
                'boolean',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Warehouse::create($validated);

        return redirect()
            ->route('admin.warehouses.index')
            ->with('success', 'انبار ایجاد شد.');
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->loadCount('orders');

        $recentOrders = $warehouse->orders()
            ->with([
                'customer.user:id,name,email',
            ])
            ->latest('id')
            ->limit(10)
            ->get();

        return view(
            'admin.warehouses.show',
            compact('warehouse', 'recentOrders')
        );
    }

    public function edit(Warehouse $warehouse)
    {
        return view('admin.warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('warehouses', 'code')->ignore($warehouse->id),
            ],

            'city' => [
                'nullable',
                'string',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'is_active' => [
                'boolean',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $warehouse->update($validated);

        return redirect()
            ->route('admin.warehouses.show', $warehouse)
            ->with('success', 'انبار بروزرسانی شد.');
    }

    public function destroy(Warehouse $warehouse)
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent deleting warehouse with orders
        |--------------------------------------------------------------------------
        */

        if ($warehouse->orders()->exists()) {
            return back()->with(
                'error',
                'انباری که سفارش دارد قابل حذف نیست.'
            );
        }

        $warehouse->delete();

        return redirect()
            ->route('admin.warehouses.index')
            ->with('success', 'انبار حذف شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Activate warehouse
    |--------------------------------------------------------------------------
    */

    public function activate(Warehouse $warehouse)
    {
        $warehouse->update([
            'is_active' => true,
        ]);

        return back()->with('success', 'انبار فعال شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Deactivate warehouse
    |--------------------------------------------------------------------------
    */

    public function deactivate(Warehouse $warehouse)
    {
        /*
        |--------------------------------------------------------------------------
        | Optional safety check
        |--------------------------------------------------------------------------
        | اگر خواستی سخت‌گیرانه‌تر باشی، می‌توانی اجازه غیرفعال کردن انباری که
        | سفارش فعال دارد را ندهی. فعلاً فقط status را تغییر می‌دهیم.
        */

        $warehouse->update([
            'is_active' => false,
        ]);

        return back()->with('success', 'انبار غیرفعال شد.');
    }
}

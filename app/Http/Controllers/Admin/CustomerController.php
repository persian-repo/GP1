<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query()
            ->with(['user'])
            ->withCount('orders')
            ->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {

                $q->where('phone', 'like', "%{$search}%")
                    ->orWhere('national_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });

            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('has_orders')) {
            if ($request->has_orders === 'yes') {
                $query->has('orders');
            }

            if ($request->has_orders === 'no') {
                $query->doesntHave('orders');
            }
        }

        $customers = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        $customer = new Customer([
            'is_active' => true,
        ]);

        return view('admin.customers.create', compact('customer'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateCustomer($request);

        $validated['is_active'] = $request->boolean('is_active');

        Customer::create($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'مشتری با موفقیت ایجاد شد.');
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'user',
            'orders' => function ($query) {
                $query->latest();
            }
        ]);

        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $customer->load('user');

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $this->validateCustomer($request, $customer);

        $validated['is_active'] = $request->boolean('is_active');

        $customer->update($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'اطلاعات مشتری بروزرسانی شد.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->orders()->exists()) {
            return back()->with('error', 'این مشتری سفارش دارد و قابل حذف نیست.');
        }

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'مشتری حذف شد.');
    }

    public function activate(Customer $customer)
    {
        $customer->update([
            'is_active' => true,
        ]);

        return back()->with('success', 'مشتری فعال شد.');
    }

    public function deactivate(Customer $customer)
    {
        $customer->update([
            'is_active' => false,
        ]);

        return back()->with('success', 'مشتری غیرفعال شد.');
    }

    private function validateCustomer(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('customers', 'user_id')->ignore($customer?->id),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'national_code' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('customers', 'national_code')->ignore($customer?->id),
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);
    }
}

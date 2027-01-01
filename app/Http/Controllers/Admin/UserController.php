<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->withCount([
                'orders',
                'tickets',
            ])
            ->with([
                'roles:id,name'
            ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($search = $request->get('search')) {

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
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
        | Role Filter
        |--------------------------------------------------------------------------
        */

        if ($role = $request->get('role')) {

            $query->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        $users = $query
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $roles = Role::pluck('name');

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function show(User $user)
    {
        $user->load([
            'roles:id,name',
            'customer',
            'orders' => function ($q) {
                $q->latest()->limit(10);
            },
            'tickets' => function ($q) {
                $q->latest()->limit(10);
            }
        ]);

        return view('admin.users.show', compact('user'));
    }

    public function create()
    {
        $roles = Role::pluck('name');

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'string',
                'min:6'
            ],

            'is_active' => [
                'boolean'
            ],

            'roles' => [
                'array'
            ],

            'roles.*' => [
                'exists:roles,name'
            ]
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $user->syncRoles($validated['roles'] ?? []);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'کاربر ایجاد شد.');
    }

    public function edit(User $user)
    {
        $roles = Role::pluck('name');

        $user->load('roles');

        return view(
            'admin.users.edit',
            compact('user', 'roles')
        );
    }

    public function update(Request $request, User $user)
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent editing super admin by non super admin
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('super-admin') && !auth()->user()->hasRole('super-admin')) {
            abort(403);
        }

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],

            'password' => [
                'nullable',
                'string',
                'min:6'
            ],

            'is_active' => [
                'boolean'
            ],

            'roles' => [
                'array'
            ],

            'roles.*' => [
                'exists:roles,name'
            ]
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        $user->syncRoles($validated['roles'] ?? []);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'کاربر بروزرسانی شد.');
    }

    public function destroy(User $user)
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent deleting self
        |--------------------------------------------------------------------------
        */

        if (auth()->id() === $user->id) {

            return back()->with(
                'error',
                'نمی‌توانید خودتان را حذف کنید.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent deleting super admin
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('super-admin')) {

            return back()->with(
                'error',
                'امکان حذف سوپر ادمین وجود ندارد.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent deleting users with orders
        |--------------------------------------------------------------------------
        */

        if ($user->orders()->exists()) {

            return back()->with(
                'error',
                'کاربری که سفارش دارد قابل حذف نیست.'
            );
        }

        $user->tickets()->delete();
        $user->ticketMessages()->delete();

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'کاربر حذف شد.');
    }

    /*
    |--------------------------------------------------------------------------
    | Activate
    |--------------------------------------------------------------------------
    */

    public function activate(User $user)
    {
        $user->update([
            'is_active' => true
        ]);

        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | Deactivate
    |--------------------------------------------------------------------------
    */

    public function deactivate(User $user)
    {
        if ($user->id === auth()->id()) {

            return back()->with(
                'error',
                'نمی‌توانید خودتان را غیرفعال کنید.'
            );
        }

        $user->update([
            'is_active' => false
        ]);

        return back();
    }
}

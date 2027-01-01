<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{


    /**
     * نمایش لیست نقش‌ها به همراه تعداد کاربران متصل و پیش‌نمایش دسترسی‌ها
     */
    public function index()
    {
        $roles = Role::withCount('users')
            ->with('permissions:id,name')
            ->latest('id')
            ->get();

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * صفحه ساخت نقش جدید
     */
    public function create()
    {
        // دریافت دسترسی‌ها و گروه‌بندی آن‌ها بر اساس بخش مربوطه برای نمایش تمیز در Blade
        $permissions = Permission::all()->groupBy(function($permission) {
            // حدس زدن گروه بر اساس کلمه دوم نام دسترسی (مثلاً view products -> products)
            $parts = explode(' ', $permission->name);
            return count($parts) > 1 ? $parts[1] : 'other';
        });

        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * ذخیره نقش جدید و تخصیص دسترسی‌های انتخابی
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:roles,name'
            ],
            'permissions' => [
                'nullable',
                'array'
            ],
            'permissions.*' => [
                'exists:permissions,name'
            ]
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web'
        ]);

        if (!empty($validated['permissions'])) {
            $role->givePermissionTo($validated['permissions']);
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "نقش «{$role->name}» با موفقیت ایجاد شد.");
    }

    /**
     * صفحه ویرایش نقش و دسترسی‌های آن
     */
    public function edit(Role $role)
    {
        // جلوگیری از ویرایش نقش super-admin برای حفظ امنیت و پایداری سیستم
        if ($role->name === 'super-admin') {
            return redirect()
                ->route('admin.roles.index')
                ->with('error', 'نقش سوپر ادمین غیرقابل ویرایش است.');
        }

        // دریافت دسترسی‌ها و گروه‌بندی آن‌ها
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode(' ', $permission->name);
            return count($parts) > 1 ? $parts[1] : 'other';
        });

        $role->load('permissions');

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    /**
     * بروزرسانی نقش و همگام‌سازی دسترسی‌ها
     */
    public function update(Request $request, Role $role)
    {
        if ($role->name === 'super-admin') {
            abort(403, 'امکان ویرایش نقش سوپر ادمین وجود ندارد.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($role->id)
            ],
            'permissions' => [
                'nullable',
                'array'
            ],
            'permissions.*' => [
                'exists:permissions,name'
            ]
        ]);

        $role->update([
            'name' => $validated['name']
        ]);

        // همگام‌سازی دسترسی‌ها (حذف دسترسی‌های قدیمی و انتساب دسترسی‌های جدید)
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "نقش «{$role->name}» با موفقیت بروزرسانی شد.");
    }

    /**
     * حذف نقش
     */
    public function destroy(Role $role)
    {
        // جلوگیری از حذف نقش حیاتی super-admin
        if ($role->name === 'super-admin') {
            return back()->with('error', 'نقش سوپر ادمین غیرقابل حذف است.');
        }

        // جلوگیری از حذف نقشی که به کاربری اختصاص داده شده است
        if ($role->users()->exists()) {
            return back()->with(
                'error',
                "نقش «{$role->name}» به {$role->users()->count()} کاربر متصل است و امکان حذف آن وجود ندارد."
            );
        }

        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'نقش مورد نظر با موفقیت حذف شد.');
    }
}
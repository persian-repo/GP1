<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // پاک کردن cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | Permissions
        |--------------------------------------------------------------------------
        */

        $permissions = [

            // users
            'manage users',
            'create users',
            'edit users',
            'delete users',
            
            'view dashboard',

            // roles
            'manage roles',

            // products
            'manage products',
            'create products',
            'edit products',
            'delete products',

            // categories
            'manage categories',

            // orders
            'view orders',
            'update orders',
            'cancel orders',

            // customers
            'view customers',
            'edit customers',

            // posts
            'manage posts',

            // comments
            'manage comments',

            // homepage
            'manage homepage',

            // settings
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }


        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $support = Role::firstOrCreate(['name' => 'support']);


        /*
        |--------------------------------------------------------------------------
        | Assign permissions
        |--------------------------------------------------------------------------
        */

        // super admin -> همه دسترسی‌ها
        $superAdmin->givePermissionTo(Permission::all());


        // admin
        $admin->givePermissionTo([
            'manage products',
            'create products',
            'edit products',
            'delete products',

            'manage categories',

            'view orders',
            'update orders',
            'cancel orders',

            'view customers',
            'edit customers',

            'manage comments',
            'manage homepage',
        ]);


        // editor
        $editor->givePermissionTo([
            'manage posts',
            'manage comments',
        ]);


        // support
        $support->givePermissionTo([
            'view orders',
            'update orders',
            'view customers',
        ]);
    }
}

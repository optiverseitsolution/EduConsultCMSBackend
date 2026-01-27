<?php
//
//namespace Database\Seeders;
//
//use Illuminate\Database\Seeder;
//use Spatie\Permission\Models\Role;
//use Spatie\Permission\Models\Permission;
//
//class RolePermissionSeeder extends Seeder
//{
//    public function run()
//    {
//        // Reset cached roles & permissions
//        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
//
//        // Create permissions (only if not exists)
//        Permission::firstOrCreate(['name' => 'view users', 'guard_name' => 'web']);
//        Permission::firstOrCreate(['name' => 'create users', 'guard_name' => 'web']);
//        Permission::firstOrCreate(['name' => 'update users', 'guard_name' => 'web']);
//        Permission::firstOrCreate(['name' => 'delete users', 'guard_name' => 'web']);
//
//        // Create roles and assign permissions
////        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
////        $superAdmin->syncPermissions(Permission::all());
////
////        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
////        $admin->syncPermissions(['view users', 'create users', 'update users']);
//    }
//}


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Clear cached permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Modules in your system
        $modules = [
            'users',
            'students',
            'universities',
            'consultancies',
            'courses',
            'counselors',
            'fee-structures',
            'admin-profile',
            'roles'
        ];

        // Allowed actions
        $actions = ['view', 'create', 'update', 'delete'];

        // ============================
        // CREATE PERMISSIONS
        // ============================
        foreach ($modules as $module) {
            foreach ($actions as $action) {

                $name = $action . ' ' . $module;
                $slug = strtolower(str_replace(' ', '-', $name));

                Permission::create([
                    'name' => $name,
                    'slug' => $slug,
                    'guard_name' => 'web'
                ]);
            }
        }

        // ============================
        // CREATE ROLES
        // ============================

        $superAdmin = Role::create([
            'name' => 'Super Admin',
            'guard_name' => 'web'
        ]);

        $admin = Role::create([
            'name' => 'Admin',
            'guard_name' => 'web'
        ]);

        // ============================
        // ASSIGN PERMISSIONS
        // ============================

        // Super Admin -> All Permissions
        $superAdmin->syncPermissions(Permission::all());

        // Admin -> Limited Permissions
        $admin->syncPermissions([
            'view users',
            'create users',
            'update users',

            'view students',
            'create students',
            'update students',

            'view universities',
            'create universities',
            'update universities',

            'view consultancies',
            'create consultancies',
            'update consultancies',

            'view courses',
            'create courses',
            'update courses',

            'view counselors',
            'create counselors',
            'update counselors',

            'view fee-structures',
            'create fee-structures',
            'update fee-structures',

            'view admin-profile',
            'update admin-profile'
        ]);
    }
}

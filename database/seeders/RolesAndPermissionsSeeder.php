<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Admin permissions
            'view admin dashboard',
            'manage users',
            'manage roles',
            'manage permissions',
            'manage products',
            'manage categories',
            'manage brands',
            'manage orders',
            'manage customers',
            'view admin reports',
            
            // User permissions
            'view user dashboard',
            'view products',
            'place orders',
            'view own orders',
            'update profile',
            'view own profile',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // Assign permissions to admin role
        $adminRole->syncPermissions([
            'view admin dashboard',
            'manage users',
            'manage roles',
            'manage permissions',
            'manage products',
            'manage categories',
            'manage brands',
            'manage orders',
            'manage customers',
            'view admin reports',
        ]);

        // Assign permissions to user role
        $userRole->syncPermissions([
            'view user dashboard',
            'view products',
            'place orders',
            'view own orders',
            'update profile',
            'view own profile',
        ]);

        // Create admin user if not exists
        $admin = User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Admin User',
            'password' => bcrypt('admin@123'),
        ]);
        $admin->assignRole('admin');

        // Create regular user if not exists
        $user = User::firstOrCreate([
            'email' => 'user@gmail.com',
        ], [
            'name' => 'Regular User',
            'password' => bcrypt('admin@123'),
        ]);
        $user->assignRole('user');
    }
}

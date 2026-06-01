<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage dashboard',
            'manage sliders',
            'manage projects',
            'manage news',
            'manage reports',
            'manage partners',
            'manage reach',
            'manage team',
            'manage gallery',
            'manage settings',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $roleAdmin = Role::create(['name' => 'super-admin']);
        $roleAdmin->givePermissionTo(Permission::all());

        $roleManager = Role::create(['name' => 'manager']);
        $roleManager->givePermissionTo([
            'manage dashboard',
            'manage projects',
            'manage news',
            'manage team',
            'manage gallery',
        ]);

        $roleMember = Role::create(['name' => 'member']);
        // Members don't have manage permissions by default

        // Create initial Super Admin if not exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@ijmaa.org'],
            [
                'name' => 'Ijma Admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($roleAdmin);
    }
}

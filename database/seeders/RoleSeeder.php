<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar permission yang akan dibuat (gunakan firstOrCreate agar aman)
        $permissions = [
            'manage employees',
            'manage schedules',
            'manage payroll',
            'view all attendance',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Role Super Admin – beri semua permission
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // Role Manager
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $manager->syncPermissions(['view all attendance']);

        // Role Karyawan (tanpa permission khusus)
        Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);
    }
}
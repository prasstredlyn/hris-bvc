<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\EmployeeHourlyRate;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => bcrypt('password'),
            'employee_code' => 'SA001',
            'position' => 'CEO IT',
        ]);
        $admin->assignRole('super-admin');

        $manager = User::create([
            'name' => 'Manager Satu',
            'email' => 'manager@company.com',
            'password' => bcrypt('password'),
            'employee_code' => 'MGR001',
            'position' => 'Manajer',
        ]);
        $manager->assignRole('manager');

        $emp1 = User::create([
            'name' => 'Karyawan A',
            'email' => 'emp.a@company.com',
            'password' => bcrypt('password'),
            'employee_code' => 'EMP001',
            'manager_id' => $manager->id,
            'weekly_off_day' => 6,
            'position' => 'Kasir',
        ]);
        $emp1->assignRole('employee');
        EmployeeHourlyRate::create([
            'user_id' => $emp1->id,
            'hourly_rate' => 25000,
            'effective_date' => now()->startOfMonth(),
        ]);

        $emp2 = User::create([
            'name' => 'Karyawan B',
            'email' => 'emp.b@company.com',
            'password' => bcrypt('password'),
            'employee_code' => 'EMP002',
            'manager_id' => $manager->id,
            'weekly_off_day' => 5,
            'position' => 'Pramuniaga',
        ]);
        $emp2->assignRole('employee');
        EmployeeHourlyRate::create([
            'user_id' => $emp2->id,
            'hourly_rate' => 28000,
            'effective_date' => now()->startOfMonth(),
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    public function run(): void
    {
        // Manajer Vita
        User::firstOrCreate(
            ['email' => 'vita@vitafashion.com'],
            [
                'name'          => 'Vita',
                'password'      => Hash::make('password'),
                'employee_code' => 'MGR002',
                'position'      => 'Manajer',
            ]
        )->assignRole('manager');

        // Manajer Arista
        User::firstOrCreate(
            ['email' => 'arista@vitafashion.com'],
            [
                'name'          => 'Arista',
                'password'      => Hash::make('password'),
                'employee_code' => 'MGR003',
                'position'      => 'Manajer',
            ]
        )->assignRole('manager');

           $this->call([
        RoleSeeder::class,
        ShiftSeeder::class,
        UserSeeder::class,
        ManagerSeeder::class,   // ← tambahkan ini
    ]);
    }
}
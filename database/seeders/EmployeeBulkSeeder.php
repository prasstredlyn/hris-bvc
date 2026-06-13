<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\EmployeeHourlyRate;
use Illuminate\Support\Facades\Hash;

class EmployeeBulkSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                'name'          => 'Arista Putri Edlyn',
                'email'         => 'aristaputri@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP003',
                'position'      => 'Supervisor',
                'monthly_salary'=> 2359488,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Indah',
                'email'         => 'indah@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP004',
                'position'      => 'Kasir',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Luluk',
                'email'         => 'luluk@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP005',
                'position'      => 'Kasir',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Ollan',
                'email'         => 'ollan@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP006',
                'position'      => 'Pramuniaga + Tim Kreatif', // bisa digabung
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Aziz',
                'email'         => 'aziz@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP007',
                'position'      => 'Kasir',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Pak Tarno',
                'email'         => 'tarno@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP008',
                'position'      => 'Satpam',
                'monthly_salary'=> 2500000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Lala',
                'email'         => 'lala@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP009',
                'position'      => 'Supervisor',
                'monthly_salary'=> 2359488,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Vika',
                'email'         => 'vika@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP010',
                'position'      => 'Kasir',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Kharisma',
                'email'         => 'kharisma@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP011',
                'position'      => 'Kasir',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Zahroh',
                'email'         => 'zahroh@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP012',
                'position'      => 'Kasir',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Ravik',
                'email'         => 'ravik@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP013',
                'position'      => 'Gudang',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Irul',
                'email'         => 'irul@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP014',
                'position'      => 'Pramuniaga',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Satriya',
                'email'         => 'satriya@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP015',
                'position'      => 'Pramuniaga',
                'monthly_salary'=> 2000000,
                'weekly_off_day'=> null,
            ],
            [
                'name'          => 'Royan',
                'email'         => 'royan@vitafashion.com',
                'password'      => Hash::make('password'),
                'employee_code' => 'EMP016',
                'position'      => 'Satpam',
                'monthly_salary'=> 2500000,
                'weekly_off_day'=> null,
            ],
        ];

        foreach ($employees as $data) {
            // Hitung tarif per jam dari gaji bulanan
            $hourlyRate = round($data['monthly_salary'] / 208);

            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'           => $data['name'],
                    'password'       => $data['password'],
                    'employee_code'  => $data['employee_code'],
                    'position'       => $data['position'],
                    'monthly_salary' => $data['monthly_salary'],
                    'weekly_off_day' => $data['weekly_off_day'],
                ]
            );

            $user->assignRole('employee');

            // Buat tarif per jam jika belum ada
            EmployeeHourlyRate::firstOrCreate(
                ['user_id' => $user->id, 'effective_date' => now()->startOfMonth()],
                ['hourly_rate' => $hourlyRate]
            );
        }
    }
}
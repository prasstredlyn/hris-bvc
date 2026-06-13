<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    $this->call([
        RoleSeeder::class,
        ShiftSeeder::class,
        UserSeeder::class,
    ]);

    // Default settings
Setting::updateOrCreate(['key' => 'company_name'], ['value' => 'VITA FASHION STORE']);
Setting::updateOrCreate(['key' => 'developer_name'], ['value' => '@prasstredlyn']);
Setting::updateOrCreate(['key' => 'app_name'], ['value' => 'AbsensiVFS']);
Setting::updateOrCreate(['key' => 'company_address'], ['value' => 'Jl. Contoh No. 123, Solo']);
Setting::updateOrCreate(['key' => 'late_tolerance'], ['value' => '11']);
Setting::updateOrCreate(['key' => 'gps_radius'], ['value' => '50']);
Setting::updateOrCreate(['key' => 'center_lat'], ['value' => '-7.5567']);
Setting::updateOrCreate(['key' => 'center_lon'], ['value' => '110.8255']);
Setting::updateOrCreate(['key' => 'require_selfie_out'], ['value' => '1']);
Setting::updateOrCreate(['key' => 'require_gps'], ['value' => '1']);
Setting::updateOrCreate(['key' => 'overtime_rate'], ['value' => '1.0']);
Setting::updateOrCreate(['key' => 'max_overtime_hours'], ['value' => '4']);
}
}
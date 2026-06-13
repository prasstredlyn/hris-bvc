<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shift;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        // Shift reguler (8 jam)
        Shift::firstOrCreate(['name' => 'Reguler 1 - 8 Jam'], ['start_time' => '08:00', 'end_time' => '16:00']);
        Shift::firstOrCreate(['name' => 'Reguler 2 - 8 Jam'], ['start_time' => '14:00', 'end_time' => '22:00']);

        // Shift khusus Satpam (10 jam)
        Shift::firstOrCreate(['name' => 'Satpam Pagi - 10 Jam'], ['start_time' => '08:00', 'end_time' => '18:00']);
        Shift::firstOrCreate(['name' => 'Satpam Malam - 10 Jam'], ['start_time' => '18:00', 'end_time' => '04:00']);
    }
}
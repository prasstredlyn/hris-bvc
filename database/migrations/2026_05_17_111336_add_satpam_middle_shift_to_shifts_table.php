<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Shift;

return new class extends Migration
{
    public function up(): void
    {
        // Hanya tambahkan jika belum ada
        if (!Shift::where('name', 'Satpam Middle - 10 Jam')->exists()) {
            Shift::create([
                'name'       => 'Satpam Middle - 10 Jam',
                'start_time' => '12:00',
                'end_time'   => '22:00',
            ]);
        }
    }

    public function down(): void
    {
        Shift::where('name', 'Satpam Middle - 10 Jam')->delete();
    }
};
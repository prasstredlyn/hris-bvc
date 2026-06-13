<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_code')->unique()->nullable();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            // Hari libur mingguan (0=Minggu, 1=Senin, ... 6=Sabtu), null = belum diatur
            $table->tinyInteger('weekly_off_day')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['employee_code', 'manager_id', 'weekly_off_day']);
        });
    }
};
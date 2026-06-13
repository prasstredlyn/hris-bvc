<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->boolean('is_day_off')->default(false); // true = libur
            $table->timestamps();

            $table->unique(['user_id', 'date']); // satu karyawan hanya satu jadwal/hari
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_schedules');
    }
};
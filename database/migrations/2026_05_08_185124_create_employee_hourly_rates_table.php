<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_hourly_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('hourly_rate', 10, 2);         // tarif per jam
            $table->date('effective_date');                // berlaku sejak tanggal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_hourly_rates');
    }
};
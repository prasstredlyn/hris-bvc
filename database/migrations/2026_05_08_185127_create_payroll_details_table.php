<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payroll_period_id')->constrained('payroll_periods')->cascadeOnDelete();
            $table->unsignedInteger('total_worked_minutes');
            $table->unsignedInteger('total_late_minutes');
            $table->decimal('hourly_rate', 10, 2);
            $table->decimal('gross_amount', 12, 2);      // jam kerja x tarif
            $table->decimal('deduction_amount', 12, 2);  // potongan telat
            $table->decimal('net_amount', 12, 2);        // bersih
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_details');
    }
};
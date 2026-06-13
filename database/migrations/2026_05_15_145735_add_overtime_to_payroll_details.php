<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll_details', function (Blueprint $table) {
            $table->unsignedInteger('overtime_minutes')->default(0)->after('bonus_amount');
            $table->decimal('overtime_amount', 12, 2)->default(0)->after('overtime_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('payroll_details', function (Blueprint $table) {
            $table->dropColumn(['overtime_minutes', 'overtime_amount']);
        });
    }
};
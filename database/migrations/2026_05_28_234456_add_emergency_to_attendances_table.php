<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->boolean('is_emergency')->default(false)->after('lon_out');
            $table->text('emergency_reason')->nullable()->after('is_emergency');
            $table->foreignId('emergency_by')->nullable()->constrained('users')->nullOnDelete()->after('emergency_reason');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['emergency_by']);
            $table->dropColumn(['is_emergency', 'emergency_reason', 'emergency_by']);
        });
    }
};
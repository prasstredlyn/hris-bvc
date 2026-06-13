<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->date('birth_date')->nullable()->after('address');
            $table->enum('gender', ['L', 'P'])->nullable()->after('birth_date');
            $table->string('profile_photo')->nullable()->after('gender');
            $table->date('join_date')->nullable()->after('profile_photo');
            $table->enum('employment_status', ['Tetap', 'Kontrak', 'Magang', 'Resign'])
                  ->default('Tetap')->after('join_date');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'address', 'birth_date', 'gender',
                'profile_photo', 'join_date', 'employment_status'
            ]);
        });
    }
};
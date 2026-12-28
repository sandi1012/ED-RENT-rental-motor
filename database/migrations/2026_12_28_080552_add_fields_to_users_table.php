<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
          $table->string('phone', 20)->nullable();
          $table->string('ktp_number', 16)->nullable();
          $table->string('sim_number', 30)->nullable();
          $table->string('profile_photo')->nullable();
          $table->string('role', 20)->default('customer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
           $table->dropColumn([
            'phone',
            'ktp_number',
            'sim_number',
            'profile_photo',
            'role'
        ]); 
        });
    }
};

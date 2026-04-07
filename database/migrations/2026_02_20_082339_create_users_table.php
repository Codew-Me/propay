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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['admin', 'merchant', 'customer'])->default('merchant');
            $table->string('business_name')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('business_type')->nullable();
            $table->string('password');
            $table->enum('status', ['pending', 'approved', 'rejected', 'active'])->default('pending');
            $table->string('email_verification_token')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

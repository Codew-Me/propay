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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Basic, Standard, Premium
            $table->string('slug')->unique(); // basic, standard, premium
            $table->text('description')->nullable();
            $table->decimal('transaction_fee_percentage', 5, 2)->default(2.9); // 2.9%
            $table->decimal('transaction_fee_fixed', 10, 2)->default(0.30); // $0.30
            $table->decimal('monthly_limit', 15, 2)->nullable(); // NULL = unlimited
            $table->json('features')->nullable(); // Array of features
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};

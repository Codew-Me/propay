<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add new columns if they don't exist
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'merchant', 'customer'])->default('merchant')->after('id');
            }
            if (!Schema::hasColumn('users', 'business_name')) {
                $table->string('business_name')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'owner_name')) {
                $table->string('owner_name')->nullable()->after('business_name');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->enum('status', ['pending', 'approved', 'rejected', 'active'])->default('pending')->after('password');
            }
            if (!Schema::hasColumn('users', 'email_verification_token')) {
                $table->string('email_verification_token')->nullable()->after('status');
            }
        });

        // Rename company_name to business_name using raw SQL (MariaDB compatible)
        if (Schema::hasColumn('users', 'company_name') && !Schema::hasColumn('users', 'business_name')) {
            DB::statement('ALTER TABLE users CHANGE company_name business_name VARCHAR(255) NULL');
        } elseif (Schema::hasColumn('users', 'company_name') && Schema::hasColumn('users', 'business_name')) {
            // Copy data and drop old column
            DB::statement('UPDATE users SET business_name = company_name WHERE business_name IS NULL');
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('company_name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'business_name')) {
                $table->dropColumn('business_name');
            }
            if (Schema::hasColumn('users', 'owner_name')) {
                $table->dropColumn('owner_name');
            }
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('users', 'email_verification_token')) {
                $table->dropColumn('email_verification_token');
            }
        });
    }
};

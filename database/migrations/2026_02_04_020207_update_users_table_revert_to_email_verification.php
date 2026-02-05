<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop phone verification columns
            $table->dropColumn([
                'phone',
                'phone_verified_at',
                'phone_verification_code',
                'phone_code_expires_at',
            ]);

            // Drop is_verified column (pakai email_verified_at saja)
            $table->dropColumn('is_verified');

            // Add email_verified_at if not exists
            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }

            // Keep is_approved untuk seller approval
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert back
            $table->string('phone', 20)->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->string('phone_verification_code', 255)->nullable();
            $table->timestamp('phone_code_expires_at')->nullable();
            $table->boolean('is_verified')->default(false);
        });
    }
};

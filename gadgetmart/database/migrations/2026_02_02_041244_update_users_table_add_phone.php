<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah phone number
            $table->string('phone', 20)->nullable()->after('email');

            // Ganti email_verified_at jadi phone_verified_at
            $table->renameColumn('email_verified_at', 'phone_verified_at');

            // Tambah phone verification fields
            $table->string('phone_verification_code')->nullable()->after('phone_verified_at');
            $table->timestamp('phone_code_expires_at')->nullable()->after('phone_verification_code');

            // Untuk seller approval
            $table->boolean('is_approved')->default(false)->after('is_verified');

            // Untuk logistic staff & courier
            $table->timestamp('last_login_at')->nullable()->after('is_approved');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'phone_verification_code', 'phone_code_expires_at', 'is_approved', 'last_login_at']);
            $table->renameColumn('phone_verified_at', 'email_verified_at');
        });
    }
};

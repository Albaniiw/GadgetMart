<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Membuat test data untuk:
     * - 1 Admin
     * - 3 Sellers (1 approved, 2 pending)
     * - 10 Customers (semua verified)
     * - 3 Logistic Staff
     * - 5 Couriers
     */
    public function run(): void
    {
        // ==========================================
        // 1. ADMIN (1 user)
        // ==========================================
        User::create([
            'name' => 'Admin GadgetMart',
            'email' => 'admin@gadgetmart.com',
            'phone' => '08123456789',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'is_verified' => true,                    // Phone verified
            'is_approved' => true,                    // Admin tidak perlu approval
            'phone_verified_at' => now(),
            'phone_verification_code' => null,
            'phone_code_expires_at' => null,
            'reset_token' => null,
            'remember_token' => null,
            'last_login_at' => now(),
        ]);

        // ==========================================
        // 2. SELLERS (3 users)
        // ==========================================

        // Seller 1 - APPROVED
        User::create([
            'name' => 'Toko Elektronik Jaya',
            'email' => 'seller1@gadgetmart.com',
            'phone' => '08234567890',
            'password' => Hash::make('12345678'),
            'role' => 'seller',
            'is_verified' => true,                    // Phone verified
            'is_approved' => true,                    // APPROVED (bisa jualan)
            'phone_verified_at' => now(),
            'phone_verification_code' => null,
            'phone_code_expires_at' => null,
            'reset_token' => null,
            'remember_token' => null,
            'last_login_at' => now(),
        ]);

        // Seller 2 - PENDING APPROVAL
        User::create([
            'name' => 'GadgetHub Indonesia',
            'email' => 'seller2@gadgetmart.com',
            'phone' => '08345678901',
            'password' => Hash::make('12345678'),
            'role' => 'seller',
            'is_verified' => true,                    // Phone verified
            'is_approved' => false,                   // PENDING (menunggu admin)
            'phone_verified_at' => now(),
            'phone_verification_code' => null,
            'phone_code_expires_at' => null,
            'reset_token' => null,
            'remember_token' => null,
            'last_login_at' => null,
        ]);

        // Seller 3 - PENDING APPROVAL
        User::create([
            'name' => 'Tech Store Premium',
            'email' => 'seller3@gadgetmart.com',
            'phone' => '08456789012',
            'password' => Hash::make('12345678'),
            'role' => 'seller',
            'is_verified' => true,                    // Phone verified
            'is_approved' => false,                   // PENDING (menunggu admin)
            'phone_verified_at' => now(),
            'phone_verification_code' => null,
            'phone_code_expires_at' => null,
            'reset_token' => null,
            'remember_token' => null,
            'last_login_at' => null,
        ]);

        // ==========================================
        // 3. CUSTOMERS (10 users)
        // ==========================================

        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Customer $i",
                'email' => "customer$i@gadgetmart.com",
                'phone' => '0812' . str_pad($i, 8, '0', STR_PAD_LEFT),  // 081200000001, 081200000002, etc
                'password' => Hash::make('12345678'),
                'role' => 'customer',
                'is_verified' => true,                // Semua customer verified
                'is_approved' => true,                // Customer tidak perlu approval
                'phone_verified_at' => now(),
                'phone_verification_code' => null,
                'phone_code_expires_at' => null,
                'reset_token' => null,
                'remember_token' => null,
                'last_login_at' => now()->subDays(rand(0, 30)),  // Random login hari ini sampai 30 hari lalu
            ]);
        }

        // ==========================================
        // 4. LOGISTIC STAFF (3 users)
        // ==========================================
        // Dibuat oleh admin (bukan self-register)
        // Password auto-generated (dalam praktik dikirim via email)

        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "Staff Logistik $i",
                'email' => "staff$i@gadgetmart.com",
                'phone' => '0856' . str_pad($i, 8, '0', STR_PAD_LEFT),
                'password' => Hash::make('staff' . $i . '12345'),  // Auto-generated
                'role' => 'logistic_staff',
                'is_verified' => true,                // Auto verified (dibuat admin)
                'is_approved' => true,                // Auto approved (dibuat admin)
                'phone_verified_at' => now(),
                'phone_verification_code' => null,
                'phone_code_expires_at' => null,
                'reset_token' => null,
                'remember_token' => null,
                'last_login_at' => now()->subDays(rand(0, 7)),
            ]);
        }

        // ==========================================
        // 5. COURIERS (5 users)
        // ==========================================
        // Dibuat oleh logistic staff (bukan self-register)
        // Password auto-generated (dalam praktik dikirim via email)

        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "Kurir $i",
                'email' => "courier$i@gadgetmart.com",
                'phone' => '0857' . str_pad($i, 8, '0', STR_PAD_LEFT),
                'password' => Hash::make('courier' . $i . '12345'),  // Auto-generated
                'role' => 'courier',
                'is_verified' => true,                // Auto verified (dibuat staff)
                'is_approved' => true,                // Auto approved (dibuat staff)
                'phone_verified_at' => now(),
                'phone_verification_code' => null,
                'phone_code_expires_at' => null,
                'reset_token' => null,
                'remember_token' => null,
                'last_login_at' => now()->subDays(rand(0, 5)),
            ]);
        }
    }
}

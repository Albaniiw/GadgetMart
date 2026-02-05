<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin GadgetMart',
            'email' => 'admin@gadgetmart.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);

        // Sellers
        $sellers = [
            [
                'name' => 'Toko Elektronik Jaya',
                'email' => 'seller1@gadgetmart.com',
                'is_approved' => true,
            ],
            [
                'name' => 'GadgetHub Indonesia',
                'email' => 'seller2@gadgetmart.com',
                'is_approved' => false,
            ],
            [
                'name' => 'Tech Store Premium',
                'email' => 'seller3@gadgetmart.com',
                'is_approved' => false,
            ],
        ];

        foreach ($sellers as $seller) {
            User::create([
                'name' => $seller['name'],
                'email' => $seller['email'],
                'password' => Hash::make('12345678'),
                'role' => 'seller',
                'is_approved' => $seller['is_approved'],
                'email_verified_at' => now(),
            ]);
        }

        // Customers (10)
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Customer $i",
                'email' => "customer$i@gadgetmart.com",
                'password' => Hash::make('12345678'),
                'role' => 'customer',
                'is_approved' => true,
                'email_verified_at' => now(),
            ]);
        }

        // Couriers (5)
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "Kurir $i",
                'email' => "courier$i@gadgetmart.com",
                'password' => Hash::make('12345678'),
                'role' => 'courier',
                'is_approved' => true,
                'email_verified_at' => now(),
            ]);
        }

        // Logistic Staff (3)
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "Staff Logistik $i",
                'email' => "staff$i@gadgetmart.com",
                'password' => Hash::make('12345678'),
                'role' => 'logistic_staff',
                'is_approved' => true,
                'email_verified_at' => now(),
            ]);
        }
    }
}

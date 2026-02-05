<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Order PENTING! Foreign keys harus ada dulu
        $this->call([
            // 1. Master data (no dependencies)
            CategorySeeder::class,          // Categories untuk products
            WarehouseSeeder::class,         // Warehouses untuk logistic

            // 2. Users (no dependencies)
            UserSeeder::class,              // Admin, sellers, customers, staff, couriers

            // 3. Relational data (depends on users)
            StoreSeeder::class,             // Stores (punya user_id - seller)

            // 4. Products (depends on category & store)
            ProductSeeder::class,           // Products (punya category_id & store_id)

            // 5. Customer data (depends on users)
            CustomerAddressSeeder::class,   // Addresses untuk customers

            // 6. Logistic (depends on users & warehouse)
            // LogisticStaffSeeder::class,  // Assign staff ke warehouse
            // CourierSeeder::class,        // Assign courier ke warehouse

            // 7. Orders & Shipments (depends on everything)
            // OrderSeeder::class,
            // ShipmentSeeder::class,
        ]);

        echo "\n✅ All seeders completed successfully!\n";
    }
}

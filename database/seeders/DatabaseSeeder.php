<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
            WarehouseSeeder::class,
            StoreSeeder::class,
            ProductSeeder::class,
            CustomerAddressSeeder::class,
        ]);
    }
}

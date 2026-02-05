<?php
namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{

    public function run(): void
    {
        // DC Jakarta
        Warehouse::create([
            'name' => 'DC Jakarta Pusat',
            'type' => 'dc',
            'address' => 'Jl. Kemang Raya No. 1, Jakarta Selatan',
            'province_id' => 6,
            'city_id' => 153,
            'district_id' => 1234,
            'latitude' => -6.2938,
            'longitude' => 106.8000,
        ]);

        // Warehouse Bandung
        Warehouse::create([
            'name' => 'Warehouse Bandung',
            'type' => 'warehouse',
            'address' => 'Jl. Cihampelas No. 50, Bandung',
            'province_id' => 6,
            'city_id' => 20,
            'district_id' => 5678,
            'latitude' => -6.9175,
            'longitude' => 107.6062,
        ]);

        // Warehouse Surabaya
        Warehouse::create([
            'name' => 'Warehouse Surabaya',
            'type' => 'warehouse',
            'address' => 'Jl. Ahmad Yani No. 100, Surabaya',
            'province_id' => 11,
            'city_id' => 153,
            'district_id' => 9012,
            'latitude' => -7.2506,
            'longitude' => 112.7508,
        ]);

        // Warehouse Medan
        Warehouse::create([
            'name' => 'Warehouse Medan',
            'type' => 'warehouse',
            'address' => 'Jl. Gatot Subroto No. 200, Medan',
            'province_id' => 12,
            'city_id' => 73,
            'district_id' => 1111,
            'latitude' => 3.1428,
            'longitude' => 101.6964,
        ]);
    }
}

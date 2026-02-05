<?php
namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{

    public function run(): void
    {
        $sellers = User::where('role', 'seller')->get();

        $storeData = [
            [
                'store_name' => 'Toko Elektronik Jaya',
                'store_address' => 'Jl. Merdeka No. 10, Jakarta',
                'province_id' => 6,
                'city_id' => 153,
                'district_id' => 1111,
                'latitude' => -6.2088,
                'longitude' => 106.8456,
            ],
            [
                'store_name' => 'GadgetHub Indonesia',
                'store_address' => 'Jl. Sudirman No. 50, Bandung',
                'province_id' => 6,
                'city_id' => 20,
                'district_id' => 2222,
                'latitude' => -6.9175,
                'longitude' => 107.6062,
            ],
            [
                'store_name' => 'Tech Store Premium',
                'store_address' => 'Jl. Thamrin No. 100, Surabaya',
                'province_id' => 11,
                'city_id' => 153,
                'district_id' => 3333,
                'latitude' => -7.2506,
                'longitude' => 112.7508,
            ],
        ];

        foreach ($sellers as $index => $seller) {
            if (isset($storeData[$index])) {
                Store::create([
                    'user_id' => $seller->id,
                    ...$storeData[$index],
                    'is_active' => true,
                ]);
            }
        }
    }
}

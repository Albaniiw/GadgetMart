<?php
namespace Database\Seeders;

use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerAddressSeeder extends Seeder
{

    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();

        $addressTemplates = [
            [
                'label' => 'Rumah',
                'recipient_name' => 'John Doe',
                'phone_number' => '081234567890',
                'address_detail' => 'Jl. Merdeka No. 10, RT 01 RW 02',
                'province_id' => 6,
                'city_id' => 153,
                'district_id' => 1111,
                'latitude' => -6.2088,
                'longitude' => 106.8456,
            ],
            [
                'label' => 'Kantor',
                'recipient_name' => 'John Doe',
                'phone_number' => '081234567891',
                'address_detail' => 'Jl. Sudirman No. 50, Gedung A',
                'province_id' => 6,
                'city_id' => 153,
                'district_id' => 2222,
                'latitude' => -6.1753,
                'longitude' => 106.8249,
            ],
        ];

        foreach ($customers as $customer) {
            foreach ($addressTemplates as $index => $address) {
                CustomerAddress::create([
                    'user_id' => $customer->id,
                    'is_default' => $index === 0, // First address as default
                    'is_active' => true,
                    ...$address,
                ]);
            }
        }
    }
}

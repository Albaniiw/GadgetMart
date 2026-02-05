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

        if ($customers->isEmpty()) {
            echo "\n⚠️  No customers found!\n";
            return;
        }

        $addresses = [
            [
                'label' => 'Rumah',
                'recipient_name' => 'John Doe',
                'phone_number' => '081234567890',
                'address_detail' => 'Jl. Merdeka No. 10, RT 01 RW 02',
                'province_id' => 6,     // DKI Jakarta (harus ada di DB)
                'city_id' => 153,       // Jakarta Selatan
                'district_id' => 1111,  // Gandaria
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'is_default' => true,
            ],
            [
                'label' => 'Kantor',
                'recipient_name' => 'John Doe',
                'phone_number' => '081234567891',
                'address_detail' => 'Jl. Sudirman No. 50, Gedung A',
                'province_id' => 6,
                'city_id' => 20,        // Bandung
                'district_id' => 2222,
                'latitude' => -6.9175,
                'longitude' => 107.6062,
                'is_default' => false,
            ],
        ];

        foreach ($customers as $customer) {
            foreach ($addresses as $address) {
                CustomerAddress::create([
                    'user_id' => $customer->id,
                    'is_active' => true,
                    ...$address,
                ]);
            }
        }

        echo "\n✅ CustomerAddressSeeder done!\n";
    }
}

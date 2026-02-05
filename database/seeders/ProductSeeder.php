<?php
namespace Database\Seeders;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{

    public function run(): void
    {
        $stores = Store::all();

        $products = [
            [
                'name' => 'iPhone 15 Pro Max',
                'description' => 'Smartphone flagship terbaru Apple dengan chip A17 Pro',
                'price' => 19999000,
                'stock' => 15,
                'weight' => 0.221,
                'category_id' => 1, // Smartphone
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Flagship Samsung dengan kamera 200MP dan AI features',
                'price' => 18999000,
                'stock' => 12,
                'weight' => 0.232,
                'category_id' => 1, // Smartphone
            ],
            [
                'name' => 'MacBook Pro 14" M3 Max',
                'description' => 'Laptop profesional dengan performa tinggi untuk kreator',
                'price' => 34999000,
                'stock' => 8,
                'weight' => 1.60,
                'category_id' => 2, // Laptop
            ],
            [
                'name' => 'iPad Air M2',
                'description' => 'Tablet powerful untuk produktivitas dan kreasi',
                'price' => 12999000,
                'stock' => 10,
                'weight' => 0.485,
                'category_id' => 3, // Tablet
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone wireless dengan noise cancellation terbaik',
                'price' => 4799000,
                'stock' => 25,
                'weight' => 0.250,
                'category_id' => 4, // Headphone
            ],
            [
                'name' => 'Apple Watch Ultra 2',
                'description' => 'Smartwatch premium dengan fitur kesehatan lengkap',
                'price' => 9999000,
                'stock' => 20,
                'weight' => 0.061,
                'category_id' => 5, // Smartwatch
            ],
            [
                'name' => 'DJI Mini 4 Pro',
                'description' => 'Drone compact dengan kamera 4K dan gimbal 3-axis',
                'price' => 9999000,
                'stock' => 6,
                'weight' => 0.249,
                'category_id' => 7, // Drone
            ],
            [
                'name' => 'Canon EOS R6',
                'description' => 'Kamera mirrorless full-frame untuk fotografi profesional',
                'price' => 29999000,
                'stock' => 5,
                'weight' => 0.738,
                'category_id' => 6, // Camera
            ],
            [
                'name' => 'Google Pixel 8 Pro',
                'description' => 'Smartphone dengan AI imaging dan Tensor chip',
                'price' => 17999000,
                'stock' => 14,
                'weight' => 0.221,
                'category_id' => 1, // Smartphone
            ],
            [
                'name' => 'Meta Quest 3',
                'description' => 'VR headset terbaru dengan mixed reality features',
                'price' => 6999000,
                'stock' => 9,
                'weight' => 0.600,
                'category_id' => 10, // VR/AR
            ],
        ];

        foreach ($stores as $store) {
            foreach ($products as $product) {
                Product::create([
                    'store_id' => $store->id,
                    'is_approved' => true,
                    ...$product,
                ]);
            }
        }
    }
}

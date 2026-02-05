<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed products untuk semua stores
     *
     * FIXED: Tidak ada field 'category' yang di-inject
     * Hanya pakai category_id yang valid dari database
     */
    public function run(): void
    {
        // Get stores
        $stores = Store::all();
        if ($stores->isEmpty()) {
            $this->command->error('⚠️  No stores found!');
            return;
        }

        // Get categories - mapping ke variable
        $smartphones = Category::where('name', 'Smartphone')->first();
        $laptops = Category::where('name', 'Laptop')->first();
        $tablets = Category::where('name', 'Tablet')->first();
        $headphones = Category::where('name', 'Headphone')->first();
        $smartwatches = Category::where('name', 'Smartwatch')->first();
        $cameras = Category::where('name', 'Camera')->first();
        $drones = Category::where('name', 'Drone')->first();
        $gaming = Category::where('name', 'Gaming')->first();
        $accessories = Category::where('name', 'Accessories')->first();
        $vr = Category::where('name', 'VR/AR')->first();

        // Define products - TANPA field 'category'!
        $products = [
            // SMARTPHONE
            [
                'category_id' => $smartphones->id,
                'name' => 'iPhone 15 Pro Max',
                'description' => 'Smartphone flagship terbaru Apple dengan chip A17 Pro, layar OLED 6.7"',
                'price' => 19999000,
                'stock' => 15,
                'weight' => 0.221,
            ],
            [
                'category_id' => $smartphones->id,
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Flagship Samsung dengan kamera 200MP dan AI features',
                'price' => 18999000,
                'stock' => 12,
                'weight' => 0.232,
            ],
            [
                'category_id' => $smartphones->id,
                'name' => 'Google Pixel 8 Pro',
                'description' => 'Smartphone dengan AI Pixel dan computational photography',
                'price' => 17999000,
                'stock' => 14,
                'weight' => 0.221,
            ],

            // LAPTOP
            [
                'category_id' => $laptops->id,
                'name' => 'MacBook Pro 14" M3 Max',
                'description' => 'Laptop profesional dengan performa tinggi untuk kreator',
                'price' => 34999000,
                'stock' => 8,
                'weight' => 1.60,
            ],
            [
                'category_id' => $laptops->id,
                'name' => 'Dell XPS 15',
                'description' => 'Laptop gaming/productivity, Intel Core i9, RTX 4090',
                'price' => 29999000,
                'stock' => 6,
                'weight' => 2.02,
            ],
            [
                'category_id' => $laptops->id,
                'name' => 'ASUS ROG Zephyrus G16',
                'description' => 'Gaming laptop dengan RTX 4090, display 1600p 240Hz',
                'price' => 37999000,
                'stock' => 4,
                'weight' => 2.49,
            ],

            // TABLET
            [
                'category_id' => $tablets->id,
                'name' => 'iPad Air M2',
                'description' => 'Tablet powerful untuk produktivitas dan kreasi konten',
                'price' => 12999000,
                'stock' => 10,
                'weight' => 0.485,
            ],
            [
                'category_id' => $tablets->id,
                'name' => 'Samsung Galaxy Tab S9 Ultra',
                'description' => 'Tablet premium dengan display 14.6" dan S Pen',
                'price' => 14999000,
                'stock' => 7,
                'weight' => 0.676,
            ],

            // HEADPHONE
            [
                'category_id' => $headphones->id,
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone wireless dengan noise cancellation terbaik',
                'price' => 4799000,
                'stock' => 25,
                'weight' => 0.250,
            ],
            [
                'category_id' => $headphones->id,
                'name' => 'Bose QuietComfort Ultra',
                'description' => 'Headphone premium dengan Bose noise cancellation',
                'price' => 5499000,
                'stock' => 15,
                'weight' => 0.269,
            ],
            [
                'category_id' => $headphones->id,
                'name' => 'Sennheiser Momentum 4',
                'description' => 'Over-ear headphones dengan baterai 60 jam',
                'price' => 3599000,
                'stock' => 18,
                'weight' => 0.250,
            ],

            // SMARTWATCH
            [
                'category_id' => $smartwatches->id,
                'name' => 'Apple Watch Ultra 2',
                'description' => 'Smartwatch premium dengan fitur kesehatan lengkap',
                'price' => 9999000,
                'stock' => 20,
                'weight' => 0.061,
            ],
            [
                'category_id' => $smartwatches->id,
                'name' => 'Samsung Galaxy Watch 6 Classic',
                'description' => 'Smartwatch dengan rotating bezel dan AMOLED display',
                'price' => 4999000,
                'stock' => 16,
                'weight' => 0.048,
            ],

            // CAMERA
            [
                'category_id' => $cameras->id,
                'name' => 'Canon EOS R6',
                'description' => 'Kamera mirrorless full-frame untuk fotografi profesional',
                'price' => 29999000,
                'stock' => 5,
                'weight' => 0.738,
            ],
            [
                'category_id' => $cameras->id,
                'name' => 'Sony A7R V',
                'description' => 'Mirrorless camera 61MP, E-mount, 8K video',
                'price' => 52999000,
                'stock' => 2,
                'weight' => 0.723,
            ],

            // DRONE
            [
                'category_id' => $drones->id,
                'name' => 'DJI Mini 4 Pro',
                'description' => 'Drone compact dengan kamera 4K dan gimbal 3-axis',
                'price' => 9999000,
                'stock' => 6,
                'weight' => 0.249,
            ],
            [
                'category_id' => $drones->id,
                'name' => 'DJI Air 3S',
                'description' => 'Drone profesional dengan kamera 48MP',
                'price' => 16999000,
                'stock' => 4,
                'weight' => 0.734,
            ],

            // GAMING
            [
                'category_id' => $gaming->id,
                'name' => 'PlayStation 5',
                'description' => 'Gaming console terbaru Sony dengan 4K gaming',
                'price' => 6999000,
                'stock' => 8,
                'weight' => 4.5,
            ],
            [
                'category_id' => $gaming->id,
                'name' => 'Xbox Series X',
                'description' => 'Gaming console Microsoft dengan 12 TFLOPS performa',
                'price' => 6999000,
                'stock' => 6,
                'weight' => 4.5,
            ],

            // ACCESSORIES
            [
                'category_id' => $accessories->id,
                'name' => 'Apple AirPods Pro 2',
                'description' => 'Wireless earbuds dengan active noise cancellation',
                'price' => 3799000,
                'stock' => 50,
                'weight' => 0.05,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'USB-C Hub 7-in-1',
                'description' => 'Hub multifungsi dengan HDMI 4K, USB 3.0',
                'price' => 799000,
                'stock' => 100,
                'weight' => 0.150,
            ],

            // VR/AR
            [
                'category_id' => $vr->id,
                'name' => 'Meta Quest 3',
                'description' => 'VR headset terbaru dengan mixed reality features',
                'price' => 6999000,
                'stock' => 9,
                'weight' => 0.600,
            ],
            [
                'category_id' => $vr->id,
                'name' => 'PlayStation VR2',
                'description' => 'VR headset untuk PS5 dengan display 4K OLED',
                'price' => 5499000,
                'stock' => 5,
                'weight' => 0.560,
            ],
        ];

        // Create products untuk setiap store
        foreach ($stores as $store) {
            foreach ($products as $product) {
                // LANGSUNG create tanpa unset atau spread yang rumit
                Product::create([
                    'store_id' => $store->id,
                    'category_id' => $product['category_id'],
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'weight' => $product['weight'],
                    'is_approved' => true,
                ]);
            }
        }

        $totalProducts = Product::count();
        $this->command->info("\n✅ ProductSeeder completed!");
        $this->command->info("Total products created: $totalProducts");
    }
}

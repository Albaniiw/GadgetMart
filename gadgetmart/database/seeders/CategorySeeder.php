<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{

    public function run(): void
    {
        $categories = [
            [
                'name' => 'Smartphone',
                'description' => 'Telepon pintar dan mobile devices',
            ],
            [
                'name' => 'Laptop',
                'description' => 'Komputer notebook dan laptop',
            ],
            [
                'name' => 'Tablet',
                'description' => 'Perangkat tablet dan iPad',
            ],
            [
                'name' => 'Headphone',
                'description' => 'Headphone, earphone, dan speaker',
            ],
            [
                'name' => 'Smartwatch',
                'description' => 'Jam tangan pintar dan wearables',
            ],
            [
                'name' => 'Camera',
                'description' => 'Kamera digital dan mirrorless',
            ],
            [
                'name' => 'Drone',
                'description' => 'Drone dan aerial devices',
            ],
            [
                'name' => 'Gaming',
                'description' => 'Gaming laptop, console, dan aksesori',
            ],
            [
                'name' => 'Accessories',
                'description' => 'Aksesori gadget dan elektronik',
            ],
            [
                'name' => 'VR/AR',
                'description' => 'Virtual Reality dan Augmented Reality devices',
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'description' => $category['description'],
            ]);
        }
    }
}

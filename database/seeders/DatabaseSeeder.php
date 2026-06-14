<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop ASUS ROG Zephyrus',
                'description' => 'Laptop gaming premium dengan prosesor Intel Core i9, RAM 32GB, SSD 1TB, dan grafis RTX 4080',
                'price' => 25000000,
                'stock' => 10
            ],
            [
                'name' => 'iPhone 15 Pro Max',
                'description' => 'Smartphone flagship Apple dengan layar Super Retina XDR, kamera 48MP, dan chip A17 Pro',
                'price' => 22000000,
                'stock' => 15
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Smartphone Android tercanggih dengan AI, kamera 200MP, dan S-Pen terintegrasi',
                'price' => 19000000,
                'stock' => 12
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone noise-cancelling terbaik dengan kualitas suara premium',
                'price' => 4500000,
                'stock' => 8
            ],
            [
                'name' => 'Keyboard Mechanical Logitech MX',
                'description' => 'Keyboard mechanical wireless dengan backlight RGB dan baterai tahan lama',
                'price' => 1500000,
                'stock' => 20
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
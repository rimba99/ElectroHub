<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'ASUS ROG Zephyrus G14',
                'description' => 'Laptop gaming powerful dengan AMD Ryzen 9, RTX 3060, 16GB RAM, dan layar 144Hz',
                'price' => 22000000,
                'stock' => 15,
                'category' => 'laptop',
                'brand' => 'ASUS',
                'is_featured' => true,
                'rating' => 4.5,
                'sold_count' => 120,
                'image' => 'products/asus-rog.jpg'
            ],
            [
                'name' => 'MacBook Air M2',
                'description' => 'Laptop Apple dengan chip M2, 8GB RAM, 256GB SSD, perfect untuk produktivitas',
                'price' => 18000000,
                'stock' => 20,
                'category' => 'laptop',
                'brand' => 'Apple',
                'is_featured' => true,
                'rating' => 4.8,
                'sold_count' => 200,
                'image' => 'products/macbook-air.jpg'
            ],
            [
                'name' => 'iPhone 15 Pro Max',
                'description' => 'Smartphone flagship Apple dengan chip A17 Pro, kamera 48MP, titanium design',
                'price' => 21000000,
                'stock' => 25,
                'category' => 'smartphone',
                'brand' => 'Apple',
                'is_featured' => true,
                'rating' => 4.9,
                'sold_count' => 350,
                'image' => 'products/iphone-15.jpg'
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Flagship Android dengan S Pen, kamera 200MP, layar AMOLED 6.8 inch',
                'price' => 19000000,
                'stock' => 30,
                'category' => 'smartphone',
                'brand' => 'Samsung',
                'is_featured' => true,
                'rating' => 4.7,
                'sold_count' => 280,
                'image' => 'products/samsung-s24.jpg'
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone wireless dengan Active Noise Cancelling terbaik di kelasnya',
                'price' => 5500000,
                'stock' => 40,
                'category' => 'audio',
                'brand' => 'Sony',
                'is_featured' => true,
                'rating' => 4.6,
                'sold_count' => 180,
                'image' => 'products/sony-headphone.jpg'
            ],
            [
                'name' => 'AirPods Pro 2',
                'description' => 'True wireless earbuds dengan ANC, Spatial Audio, dan USB-C charging',
                'price' => 3800000,
                'stock' => 50,
                'category' => 'audio',
                'brand' => 'Apple',
                'is_featured' => false,
                'rating' => 4.4,
                'sold_count' => 220,
                'image' => 'products/airpods-pro.jpg'
            ],
            [
                'name' => 'LG OLED C3 55 inch',
                'description' => 'Smart TV OLED 4K dengan WebOS, perfect untuk gaming dan movie',
                'price' => 18000000,
                'stock' => 10,
                'category' => 'televisi',
                'brand' => 'LG',
                'is_featured' => true,
                'rating' => 4.8,
                'sold_count' => 85,
                'image' => 'products/lg-tv.jpg'
            ],
            [
                'name' => 'Samsung Odyssey G7',
                'description' => 'Gaming monitor 32 inch curved, 240Hz, 1ms response time, QLED',
                'price' => 8500000,
                'stock' => 18,
                'category' => 'monitor',
                'brand' => 'Samsung',
                'is_featured' => false,
                'rating' => 4.3,
                'sold_count' => 95,
                'image' => 'products/samsung-monitor.jpg'
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'description' => 'Wireless mouse ergonomis untuk produktivitas dengan 8K DPI sensor',
                'price' => 1500000,
                'stock' => 60,
                'category' => 'aksesoris',
                'brand' => 'Logitech',
                'is_featured' => true,
                'rating' => 4.5,
                'sold_count' => 150,
                'image' => 'products/logitech-mouse.jpg'
            ],
            [
                'name' => 'Anker PowerBank 20000mAh',
                'description' => 'Power bank kapasitas besar dengan fast charging 65W PD',
                'price' => 650000,
                'stock' => 100,
                'category' => 'aksesoris',
                'brand' => 'Anker',
                'is_featured' => false,
                'rating' => 4.2,
                'sold_count' => 300,
                'image' => 'products/anker-powerbank.jpg'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✅ Products seeded successfully with images!');
    }
}
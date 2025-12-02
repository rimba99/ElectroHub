<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin ElectroHub',
            'email' => 'admin@electrohub.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'address' => 'Jl. Teknologi No. 123, Cyber City, Jakarta',
            'avatar' => null,
            'email_verified_at' => now(),
        ]);

        // Create customer user
        User::create([
            'name' => 'John Doe',
            'email' => 'customer@electrohub.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567891',
            'address' => 'Jl. Contoh No. 456, Bandung',
            'avatar' => null,
            'email_verified_at' => now(),
        ]);

        // Create categories
        $categories = [
            ['name' => 'Smartphone', 'slug' => 'smartphone', 'icon' => 'fa-mobile-alt', 'description' => 'Smartphone terbaru dengan teknologi canggih'],
            ['name' => 'Laptop', 'slug' => 'laptop', 'icon' => 'fa-laptop', 'description' => 'Laptop gaming dan profesional'],
            ['name' => 'Tablet', 'slug' => 'tablet', 'icon' => 'fa-tablet-alt', 'description' => 'Tablet untuk produktivitas dan hiburan'],
            ['name' => 'Audio', 'slug' => 'audio', 'icon' => 'fa-headphones', 'description' => 'Headphone, speaker, dan perangkat audio'],
            ['name' => 'Gaming', 'slug' => 'gaming', 'icon' => 'fa-gamepad', 'description' => 'Console gaming dan aksesoris'],
            ['name' => 'Wearable', 'slug' => 'wearable', 'icon' => 'fa-smartwatch', 'description' => 'Smartwatch dan wearable tech'],
            ['name' => 'TV', 'slug' => 'tv', 'icon' => 'fa-tv', 'description' => 'Televisi dan home entertainment'],
            ['name' => 'Camera', 'slug' => 'camera', 'icon' => 'fa-camera', 'description' => 'Kamera dan fotografi'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create sample products
        $products = [
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Smartphone flagship dengan kamera 200MP, S Pen, chipset Snapdragon 8 Gen 3, layar Dynamic AMOLED 2X 6.8" 120Hz, baterai 5000mAh.',
                'price' => 18999000,
                'stock' => 50,
                'category' => 'Smartphone',
                'brand' => 'Samsung',
                'is_featured' => true,
                'rating' => 4.8,
                'sold_count' => 120,
            ],
            [
                'name' => 'iPhone 15 Pro Max',
                'description' => 'iPhone terbaru dengan chip A17 Pro, kamera 48MP, desain titanium, layar Super Retina XDR 6.7", Dynamic Island.',
                'price' => 22999000,
                'stock' => 35,
                'category' => 'Smartphone',
                'brand' => 'Apple',
                'is_featured' => true,
                'rating' => 4.9,
                'sold_count' => 95,
            ],
            [
                'name' => 'MacBook Pro 16" M3 Max',
                'description' => 'Laptop profesional dengan chip M3 Max, 48GB RAM, 2TB SSD, layar Liquid Retina XDR 16.2", battery life hingga 22 jam.',
                'price' => 45999000,
                'stock' => 20,
                'category' => 'Laptop',
                'brand' => 'Apple',
                'is_featured' => true,
                'rating' => 4.9,
                'sold_count' => 45,
            ],
            [
                'name' => 'ASUS ROG Zephyrus G16',
                'description' => 'Laptop gaming dengan RTX 4070, Intel Core i9-13900H, 32GB RAM, 2TB SSD, layar OLED 16" 240Hz.',
                'price' => 32999000,
                'stock' => 25,
                'category' => 'Laptop',
                'brand' => 'ASUS',
                'is_featured' => true,
                'rating' => 4.7,
                'sold_count' => 60,
            ],
            [
                'name' => 'iPad Pro 12.9" M2',
                'description' => 'Tablet profesional dengan chip M2, layar Liquid Retina XDR 12.9", support Apple Pencil dan Magic Keyboard.',
                'price' => 18999000,
                'stock' => 40,
                'category' => 'Tablet',
                'brand' => 'Apple',
                'is_featured' => true,
                'rating' => 4.8,
                'sold_count' => 75,
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone noise cancelling premium dengan processor HD Noise Cancelling QN1, battery life 30 jam, 8 mikrofon.',
                'price' => 4999000,
                'stock' => 100,
                'category' => 'Audio',
                'brand' => 'Sony',
                'is_featured' => true,
                'rating' => 4.8,
                'sold_count' => 200,
            ],
            [
                'name' => 'PlayStation 5',
                'description' => 'Console gaming next-gen dengan SSD ultra-fast, ray tracing, controller DualSense, 4K 120Hz support.',
                'price' => 8999000,
                'stock' => 30,
                'category' => 'Gaming',
                'brand' => 'Sony',
                'is_featured' => true,
                'rating' => 4.9,
                'sold_count' => 150,
            ],
            [
                'name' => 'Apple Watch Series 9',
                'description' => 'Smartwatch dengan chip S9, layar Always-On Retina, fitur kesehatan lengkap, GPS, battery life 18 jam.',
                'price' => 7999000,
                'stock' => 60,
                'category' => 'Wearable',
                'brand' => 'Apple',
                'is_featured' => false,
                'rating' => 4.7,
                'sold_count' => 80,
            ],
            [
                'name' => 'Samsung Odyssey G9',
                'description' => 'Monitor gaming curved 49" Dual QHD, 240Hz, 1ms, Quantum Dot, HDR1000, G-Sync Compatible.',
                'price' => 19999000,
                'stock' => 15,
                'category' => 'Gaming',
                'brand' => 'Samsung',
                'is_featured' => false,
                'rating' => 4.8,
                'sold_count' => 25,
            ],
            [
                'name' => 'LG OLED C3 65"',
                'description' => 'TV OLED 4K dengan processor α9 Gen6, Dolby Vision, Dolby Atmos, webOS, gaming features 120Hz.',
                'price' => 25999000,
                'stock' => 20,
                'category' => 'TV',
                'brand' => 'LG',
                'is_featured' => true,
                'rating' => 4.9,
                'sold_count' => 40,
            ],
            [
                'name' => 'Bose QuietComfort Ultra',
                'description' => 'Headphone dengan Immersive Audio, noise cancelling terbaik, 24 jam battery life, multi-point Bluetooth.',
                'price' => 5999000,
                'stock' => 45,
                'category' => 'Audio',
                'brand' => 'Bose',
                'is_featured' => false,
                'rating' => 4.7,
                'sold_count' => 65,
            ],
            [
                'name' => 'GoPro HERO12 Black',
                'description' => 'Action camera dengan HyperSmooth 6.0, 5.3K video, 27MP photos, waterproof 10m, live streaming.',
                'price' => 6999000,
                'stock' => 35,
                'category' => 'Camera',
                'brand' => 'GoPro',
                'is_featured' => true,
                'rating' => 4.6,
                'sold_count' => 55,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('==========================================');
        $this->command->info('ELECTROHUB DATABASE SEEDED SUCCESSFULLY!');
        $this->command->info('==========================================');
        $this->command->info('Admin Login: admin@electrohub.com / password123');
        $this->command->info('Customer Login: customer@electrohub.com / password123');
        $this->command->info('Homepage: http://localhost:8000');
    }
}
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
                'name' => 'Aurora Headset',
                'slug' => 'aurora-headset',
                'category' => 'Audio',
                'description' => 'Headset premium dengan noise cancelling dan suara studio.',
                'price' => 1299000,
                'stock' => 24,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80',
                'featured' => true,
            ],
            [
                'name' => 'Nova Smartwatch',
                'slug' => 'nova-smartwatch',
                'category' => 'Wearables',
                'description' => 'Jam tangan pintar dengan monitor kesehatan dan desain elegan.',
                'price' => 1899000,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=900&q=80',
                'featured' => true,
            ],
            [
                'name' => 'Luma Kamera Mirrorless',
                'slug' => 'luma-kamera-mirrorless',
                'category' => 'Kamera',
                'description' => 'Kamera compact yang siap menangkap momen terbaik Anda.',
                'price' => 3499000,
                'stock' => 10,
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=80',
                'featured' => true,
            ],
            [
                'name' => 'Orbit Keyboard',
                'slug' => 'orbit-keyboard',
                'category' => 'Aksesoris',
                'description' => 'Keyboard mekanik dengan switch responsif dan backlight RGB.',
                'price' => 799000,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
            ],
            [
                'name' => 'Crest Speaker',
                'slug' => 'crest-speaker',
                'category' => 'Audio',
                'description' => 'Speaker portabel dengan bass kuat dan baterai tahan lama.',
                'price' => 599000,
                'stock' => 22,
                'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
            ],
            [
                'name' => 'Glow Laptop Sleeve',
                'slug' => 'glow-laptop-sleeve',
                'category' => 'Fashion',
                'description' => 'Sleeve premium untuk laptop agar tetap aman dan stylish.',
                'price' => 249000,
                'stock' => 40,
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}

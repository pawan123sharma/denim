<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@denim.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'John Customer',
            'email' => 'customer@denim.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $products = [
            ['name' => 'Classic Slim Fit Jeans', 'category' => 'Jeans', 'price' => 59.99, 'stock' => 50, 'description' => 'Timeless slim fit jeans crafted from premium stretch denim for all-day comfort.', 'sizes' => ['28', '30', '32', '34', '36'], 'colors' => ['Indigo', 'Black', 'Light Blue']],
            ['name' => 'Distressed Skinny Jeans', 'category' => 'Jeans', 'price' => 69.99, 'stock' => 35, 'description' => 'Edgy distressed skinny jeans with a modern ripped finish.', 'sizes' => ['26', '28', '30', '32'], 'colors' => ['Blue', 'Black']],
            ['name' => 'Relaxed Fit Jeans', 'category' => 'Jeans', 'price' => 54.99, 'stock' => 40, 'description' => 'Comfortable relaxed fit jeans perfect for casual everyday wear.', 'sizes' => ['30', '32', '34', '36', '38'], 'colors' => ['Medium Blue', 'Dark Blue', 'Grey']],
            ['name' => 'Denim Trucker Jacket', 'category' => 'Jackets', 'price' => 89.99, 'stock' => 25, 'description' => 'Iconic trucker jacket in washed denim with classic button-front styling.', 'sizes' => ['S', 'M', 'L', 'XL'], 'colors' => ['Light Blue', 'Dark Blue', 'Black']],
            ['name' => 'Oversized Denim Jacket', 'category' => 'Jackets', 'price' => 99.99, 'stock' => 20, 'description' => 'Trendy oversized denim jacket for a relaxed, street-style look.', 'sizes' => ['S', 'M', 'L', 'XL', 'XXL'], 'colors' => ['Washed Blue', 'White']],
            ['name' => 'Denim Western Shirt', 'category' => 'Shirts', 'price' => 44.99, 'stock' => 45, 'description' => 'Classic western-style denim shirt with snap buttons and chest pockets.', 'sizes' => ['S', 'M', 'L', 'XL'], 'colors' => ['Light Blue', 'Indigo']],
            ['name' => 'Chambray Button-Down', 'category' => 'Shirts', 'price' => 39.99, 'stock' => 60, 'description' => 'Lightweight chambray shirt, perfect for layering or wearing solo.', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'colors' => ['Blue', 'White', 'Grey']],
            ['name' => 'Denim Cargo Shorts', 'category' => 'Shorts', 'price' => 34.99, 'stock' => 55, 'description' => 'Rugged denim cargo shorts with multiple pockets for utility and style.', 'sizes' => ['28', '30', '32', '34', '36'], 'colors' => ['Blue', 'Khaki', 'Black']],
            ['name' => 'Denim Mini Skirt', 'category' => 'Skirts', 'price' => 42.99, 'stock' => 30, 'description' => 'Chic denim mini skirt with a button-front design and frayed hem.', 'sizes' => ['XS', 'S', 'M', 'L'], 'colors' => ['Light Blue', 'Black', 'White']],
            ['name' => 'Denim Midi Skirt', 'category' => 'Skirts', 'price' => 49.99, 'stock' => 28, 'description' => 'Elegant midi skirt in soft denim with a flattering A-line silhouette.', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'colors' => ['Blue', 'Dark Blue']],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}

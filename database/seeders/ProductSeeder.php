<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Hydrating Facial Cleanser',
                'category' => 'Cleanser',
                'price' => 18.00,
                'image' => 'https://placehold.co/600x400/F5EDE8/382D29?text=Cleanser',
                'is_featured' => true,
            ],
            [
                'name' => 'Vitamin C Brightening Serum',
                'category' => 'Serum',
                'price' => 25.00,
                'image' => 'https://placehold.co/600x400/F5EDE8/382D29?text=Serum',
                'is_featured' => true,
            ],
            [
                'name' => 'Daily Moisturizing Cream',
                'category' => 'Moisturizer',
                'price' => 22.00,
                'image' => 'https://placehold.co/600x400/F5EDE8/382D29?text=Moisturizer',
                'is_featured' => true,
            ],
            [
                'name' => 'Sun Protection SPF 50',
                'category' => 'Sunscreen',
                'price' => 20.00,
                'image' => 'https://placehold.co/600x400/F5EDE8/382D29?text=Sunscreen',
                'is_featured' => true,
            ],
            [
                'name' => 'Gentle Foam Cleanser',
                'category' => 'Cleanser',
                'price' => 15.00,
                'image' => 'https://placehold.co/600x400/F5EDE8/382D29?text=Foam+Cleanser',
                'is_featured' => false,
            ],
            [
                'name' => 'Rose Water Toner',
                'category' => 'Toner',
                'price' => 16.00,
                'image' => 'https://placehold.co/600x400/F5EDE8/382D29?text=Toner',
                'is_featured' => false,
            ],
            [
                'name' => 'Night Repair Serum',
                'category' => 'Serum',
                'price' => 28.00,
                'image' => 'https://placehold.co/600x400/F5EDE8/382D29?text=Night+Serum',
                'is_featured' => false,
            ],
            [
                'name' => 'Body Moisturizing Lotion',
                'category' => 'Body Care',
                'price' => 19.00,
                'image' => 'https://placehold.co/600x400/F5EDE8/382D29?text=Body+Lotion',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Box A', 'des' => 'First sample product', 'price' => 120.00],
            ['name' => 'Box B', 'des' => 'Second sample product', 'price' => 180.00],
            ['name' => 'Premium Box', 'des' => 'Premium packaging option', 'price' => 250.00],
            ['name' => 'Economy Box', 'des' => 'Affordable box for daily use', 'price' => 90.00],
            ['name' => 'Gift Box', 'des' => 'Elegant gift packaging', 'price' => 210.00],
        ];

        foreach ($products as $index => $product) {
            Product::query()->updateOrCreate(
                ['name' => $product['name']],
                $product + ['created_at' => now()->subDays($index + 1), 'updated_at' => now()->subDays($index + 1)]
            );
        }
    }
}


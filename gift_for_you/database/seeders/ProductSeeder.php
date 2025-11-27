<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create(['name' => 'Товар 1', 'price' => 1000, 'image' => 'img/product1.jpg']);
        Product::create(['name' => 'Товар 2', 'price' => 1500, 'image' => 'img/product2.jpg']);
        Product::create(['name' => 'Товар 3', 'price' => 2000, 'image' => 'img/product3.jpg']);
    }
}

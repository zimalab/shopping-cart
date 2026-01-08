<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $text = "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.";
        for ($i = 0; $i < 10; $i++) {
            $name = fake()->words(3, true);
            Product::create([
                'name' => $name,
                'sku' => $name,
                'price' => rand(10, 100),
                'stock' => rand(20, 50),
                'image' => 'img/products/product' . ($i + 1) . ".jpg",
                'description' => $text
            ]);
        }
    }
}

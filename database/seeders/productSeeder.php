<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class productSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'Iphone 15',
                'description' => 'New modern Iphone 15',
                'image_Url' => 'phones/iphone15.jpg',
                'price' => 700,
                'categories_id' => 1, // Phones
                'created_at' => now(),
                'updated_at' => now(),
                'brand' => 'Iphone',
            ],
            [
                'name' => 'ACER Aspire 3 A315-23',
                'description' => 'Acer new laptop.',
                'image_Url' => 'laptops/aspire3.jpg',
                'price' => 350,
                'categories_id' => 2, // Laptops
                'created_at' => now(),
                'updated_at' => now(),
                'brand' => 'ACER',
            ],
        
        ]);
    }
}

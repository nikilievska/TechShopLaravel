<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            ['name' => 'Phones', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laptops', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Headphones', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gaming Consoles', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Smart Watches', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

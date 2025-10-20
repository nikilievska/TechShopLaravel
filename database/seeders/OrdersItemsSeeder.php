<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrderItems;
use App\Models\Order;
use App\Models\Product;

class OrdersItemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Order::all() as $order) {
            foreach (range(1, rand(1, 5)) as $index) {
                $product = Product::inRandomOrder()->first();
                $color = ['pink', 'blue', 'green', 'black'][array_rand(['pink', 'blue', 'green', 'black'])];

                OrderItems::create([
                    'order_id' => $order->id,  
                    'product_id' => $product->id,  
                    'quantity' => rand(1, 10),  
                    'color' => $color,  
                ]);
            }
        }
    }
}

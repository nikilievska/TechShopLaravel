<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrdersSeeder extends Seeder
{
    public function run()
    {
        Order::create([
            'users_id' => 1,
            'status' => 'cancelled',
            'total' => 122.68,
            'payment_method' => 'credit_card', // or 'in_person', depending on your scenario
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}


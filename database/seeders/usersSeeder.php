<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use App\Models\User;

class usersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker=Faker::create();
        foreach(range(1,10) as $index)
        {
            User::create(
                [
                    'username' => $faker->userName,
                    'password' => Hash::make('password123'), // Example password
                    'email' => $faker->unique()->email,
                    'phone' => $faker->phoneNumber,
                    'address' => $faker->address,
                    'role' => $faker->randomElement(['admin', 'user']),
                    'created_at' => now(),
                ]
            );
        }
    }
}

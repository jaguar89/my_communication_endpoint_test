<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            Order::factory()->count(20)->create([
                'user_id' => $user->id,
                'status' => 'pending',
                'total_price' => rand(50, 200),
            ])->each(function ($order) {
                $order->update([
                    'total_price' => rand(50, 400),
                ]);
            });
        }


    }
}

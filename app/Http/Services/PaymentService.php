<?php

namespace App\Http\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{

    public function createPayment(Order $order): array
    {
        if ($order->status !== OrderStatus::PENDING)
            throw new \Exception('Order status is not pending.');

        return DB::transaction(function () use ($order) {
            $order->status = OrderStatus::PAID;
            $order->save();

            $user = User::findOrFail($order->user_id);
            $pointsToAdd = $order->total_price;

            if ($pointsToAdd >= 100) {
                $pointsToAdd += 10;
            }

            $user->points += $pointsToAdd;
            $user->save();

            return [
                'order' => $order,
                'user' => $user,
            ];

        });
    }

}

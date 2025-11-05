<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayOrderRequest;
use App\Http\Resources\PayOrderResponse;
use App\Http\Services\PaymentService;
use App\Models\Order;

class OrderController extends Controller
{
    protected PaymentService $paymentService;

    /**
     * @param PaymentService $paymentService
     */
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }


    public function payOrder(PayOrderRequest $request)
    {
        try {
            $validated = $request->validated();

            $order = Order::findOrFail($validated['order_id']);

            if ($order->user_id !== $validated['user_id']) {
                return response()->json([
                    'error' => 'User does not own this order.'
                ], 403);
            }

            $result = $this->paymentService->createPayment($order);
            return response()->json( new PayOrderResponse($result));
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);

        }
    }
}


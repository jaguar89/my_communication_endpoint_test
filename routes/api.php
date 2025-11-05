<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::post('/payment/pay_order', [OrderController::class, 'payOrder']);

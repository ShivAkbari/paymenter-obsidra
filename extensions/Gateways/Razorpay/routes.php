<?php

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;
use Paymenter\Extensions\Gateways\Razorpay\Razorpay;

Route::post('/extensions/razorpay/verify', [Razorpay::class, 'verifyPayment'])
    ->middleware(['web', 'auth', 'throttle:20,1'])
    ->name('extensions.gateways.razorpay.verify');

Route::post('/extensions/razorpay/webhook', [Razorpay::class, 'webhook'])
    ->withoutMiddleware([PreventRequestForgery::class])
    ->middleware(['throttle:60,1'])
    ->name('extensions.gateways.razorpay.webhook');

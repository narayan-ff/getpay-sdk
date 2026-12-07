<?php

use Illuminate\Support\Facades\Route;
use Sanzgrapher\GetPay\Http\CheckoutController;

Route::middleware('web')->group(function (): void {
    Route::get(config('getpay.checkout_path'), [CheckoutController::class, 'page'])
        ->middleware(config('getpay.checkout_middleware'))
        ->name(config('getpay.checkout_route'));

    Route::get(config('getpay.success_path'), [CheckoutController::class, 'callback'])
        ->middleware('getpay.redirect')
        ->name(config('getpay.success_route'));

    Route::get(config('getpay.failure_path'), [CheckoutController::class, 'callback'])
        ->name(config('getpay.failure_route'));
});

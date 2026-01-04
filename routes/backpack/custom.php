<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\ProductCrudController;
use App\Http\Controllers\Admin\OrdersCrudController;
use App\Http\Controllers\Admin\PaymentsCrudController;

Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
], function () {
    Route::crud('products', ProductCrudController::class);
    Route::crud('orders', OrdersCrudController::class);
    Route::crud('payments', PaymentsCrudController::class);
});

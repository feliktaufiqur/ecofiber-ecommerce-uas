<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;

Route::get('/', [ShopController::class, 'index'])->name('shop.home');
Route::get('/orders', [ShopController::class, 'orders'])->name('shop.orders');
Route::get('/product/{id}', [ShopController::class, 'show'])->name('shop.show');

Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/update', [CartController::class, 'update'])->name('cart.update');
    Route::get('/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
});

Route::get('/checkout', [CheckoutController::class, 'form'])->name('checkout.form');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/invoice/{invoice}', [CheckoutController::class, 'invoice'])->name('invoice.show');
Route::post('/payment/{invoice}', [PaymentController::class, 'upload'])->name('payment.upload');

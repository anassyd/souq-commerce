<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Store
Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/products', [StoreController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [StoreController::class, 'show'])->name('products.show');
Route::post('/country', [StoreController::class, 'country'])->name('country');

// Cart & checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

// Orders (signed link for guests, or the logged-in owner)
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

// Payment gateways: customer return + server webhooks (CSRF-exempt, see bootstrap/app.php)
Route::match(['get', 'post'], '/payments/{payment}/return', [PaymentController::class, 'return'])->name('payments.return');
Route::post('/payments/webhook/{gateway}', [PaymentController::class, 'webhook'])->name('payments.webhook');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/account/orders', [OrderController::class, 'index'])->name('account.orders');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

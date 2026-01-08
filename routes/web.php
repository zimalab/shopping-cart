<?php

use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;
use \App\Livewire\Products\ProductsList;
use \App\Livewire\Products\ProductsShow;
use \App\Livewire\Cart\CartPage;

Route::get('/', fn () => redirect()->route('products.list'));

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/products', ProductsList::class)
    ->name('products.list');

Route::get('/products/{product}', ProductsShow::class)
    ->name('products.show');

Route::get('/cart', CartPage::class)
    ->middleware(['auth'])
    ->name('cart.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware(['auth'])
    ->name('checkout.store');

require __DIR__.'/auth.php';

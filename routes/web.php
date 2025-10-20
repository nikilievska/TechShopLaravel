<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;


//Login form
Route::get('/', function () {
    return view('auth.login');
});

//Profile page
Route::get('/profile', function () {
    return view('profile.show');
})->middleware(['auth']);

//Listings on the dashboard
Route::get('/dashboard', [ProductController::class, 'listingProducts'])->middleware(['auth', 'verified'])->name('dashboard');

//User routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //search bar route
    Route::get('/search', [ProductController::class, 'search'])->name('product.search');

    //product details
    Route::get('/product/details/{id}', [ProductController::class, 'showProduct'])->name('product.details');
    //products listed by category
    Route::get('/product/category/{id}', [ProductController::class, 'showProductsByCategory'])->name('product.category');
    //search results route
    Route::get('/product/results/{id}', [ProductController::class, 'search'])->name('product.results');
    
    //cart routes
    Route::post('/cart/add/{product}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.view');
    Route::delete('/cart/remove/{productId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'deleteCart'])->name('cart.clear');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::patch('/cart/update/{productId}', [CartController::class, 'updateQuantity'])->name('cart.update');

    //checkout routes
    Route::get('/checkout', [CheckoutController::class, 'displayCheckout'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'processOrder'])->name('processOrder');
    //confirm order page route
    Route::get('/order.confirmation/{orderNumber}', [CheckoutController::class, 'processOrder'])->name('order.confirm');
    //order routes
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::put('orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    //view orders
    Route::get('order/view', [OrderController::class, 'viewOrder'])->name('order.view');

    //categories routes
    //route to show products filtered by category
    Route::get('/category/{id}/products', [ProductController::class, 'showProductsByCategory'])->name('category.products');

});
    //Admin routes
    Route::middleware(['auth', 'admin'])->group(function () {
    //create product
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    //edit product
    Route::get('/product/edit/{id}', [ProductController::class, 'adminEdit'])->name('product.edit');
    Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    //delete product
    Route::delete('/product/destroy/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    //category routes
    Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
});
require __DIR__.'/auth.php';

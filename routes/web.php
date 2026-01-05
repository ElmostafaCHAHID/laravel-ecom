<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/prods', [ProductController::class, 'index'])->name('products');
Route::get('/prods/{id}/show', [ProductController::class, 'show'])->name('products.show');
Route::get('/prods/form', [ProductController::class, 'create'])->name('products.form');
Route::post('/prods', [ProductController::class, 'store'])->name('products.store');
Route::get('/prods/{id}/delete', [ProductController::class, 'delete'])->name('products.delete');
Route::get('/prods/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::post('/prods/update', [ProductController::class, 'update'])->name('products.update');
Route::get('/prods/search', [ProductController::class, 'search'])->name('prods.search');
Route::get('/login', [AuthController::class, 'loginForm'])->name('auth.login');
Route::post('/login/check', [AuthController::class, 'check'])->name('auth.check');
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
Route::get('/cart/add/{id}', [ProductController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [ProductController::class, 'showCart'])->name('cart.show');
// Route::get('/cart/validate', [ProductController::class, 'validateCart'])->name('cart.validate');
// Route::get('/orders', [ProductController::class, 'listOrders'])->name('orders.list');
// Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
// Route::get('/orders/{id}/show', [OrderController::class, 'show'])->name('orders.show');
// Route::get('/orders/{id}/delete', [OrderController::class, 'delete'])->name('orders.delete');
Route::get('/cart/remove/{index}', [ProductController::class, 'removeFromCart'])
    ->name('cart.remove');
Route::get('/cart/validate', [OrderController::class, 'validateCart'])
    ->name('cart.validate');
// Route::get('/orders', [OrderController::class, 'index'])
//     ->name('orders.index');
// Route::get('/orders/{id}', [OrderController::class, 'show'])
//      ->name('orders.show');

Route::get('/orders/pdf', [OrderController::class, 'pdf'])->name('orders.pdf');


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Homepage
Route::get('/', [ProductController::class, 'home'])->name('home');

// Product list
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::view('/products/create', 'products.create')
    ->name('products.create');
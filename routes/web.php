<?php

use App\Http\Controllers\MarketplaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MarketplaceController::class, 'index'])->name('home');
Route::get('/products', [MarketplaceController::class, 'products'])->name('products');
Route::get('/products/{product:slug}', [MarketplaceController::class, 'show'])->name('products.show');

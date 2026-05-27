<?php

use App\Http\Controllers\Api\Home\HomeController;
use App\Http\Controllers\Api\Product\ProductController;
use App\Http\Controllers\Api\Setting\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [HomeController::class, 'getHomeData']);
Route::get('/products', [ProductController::class, 'getProducts']);
Route::get('/product/{id}', [ProductController::class, 'getProduct'])->name('product.show');
Route::get('/setting', [SettingController::class, 'getSettings']);


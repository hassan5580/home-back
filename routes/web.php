<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaHomeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

    Route::get('admin/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('admin/login', [AuthController::class, 'login'])->name('login.store');
    Route::post('/contact-us', [ContactUsController::class, 'store'])->name('contact-us.store');

    Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::patch('/settings/{setting}', [SettingController::class, 'update'])->name('settings.update');

        // Products CRUD (create/edit pages)
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
        Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/media-homes', [MediaHomeController::class, 'index'])->name('media-homes.index');
        Route::get('/media-homes/create', [MediaHomeController::class, 'create'])->name('media-homes.create');
        Route::post('/media-homes', [MediaHomeController::class, 'store'])->name('media-homes.store');
        Route::get('/media-homes/{mediaHome}', [MediaHomeController::class, 'show'])->name('media-homes.show');
        Route::get('/media-homes/{mediaHome}/edit', [MediaHomeController::class, 'edit'])->name('media-homes.edit');
        Route::patch('/media-homes/{mediaHome}', [MediaHomeController::class, 'update'])->name('media-homes.update');
        Route::delete('/media-homes/{mediaHome}', [MediaHomeController::class, 'destroy'])->name('media-homes.destroy');

        Route::get('/contacts', [ContactUsController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contact}', [ContactUsController::class, 'show'])->name('contacts.show');
        Route::delete('/contacts/{contact}', [ContactUsController::class, 'destroy'])->name('contacts.destroy');
    });


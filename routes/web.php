<?php

use Illuminate\Support\Facades\Route;

Route::post('/force-login', ['App\Http\Controllers\LoginController'::class, 'forceLogin'])->name('force.login');

Route::middleware(['guest', 'disableBack', 'disableRedirect'])->group(function () {
    Route::get('login', ['App\Http\Controllers\LoginController', 'login'])->name('login');
    Route::post('login', ['App\Http\Controllers\LoginController', 'postLogin'])->name('post-login');
    
    Route::get('forgot-password', ['App\Http\Controllers\LoginController', 'forgotPassword'])->name('forgot-password');
    Route::post('forgot-password', ['App\Http\Controllers\LoginController', 'postForgotPassword'])->name('post-forgot-password');
    Route::get('reset-password', ['App\Http\Controllers\LoginController', 'resetPassword'])->name('reset-password');
    Route::post('reset-password', ['App\Http\Controllers\LoginController', 'postResetPassword'])->name('post-reset-password');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::middleware(['auth', 'disableBack', 'admin'])->group(function () {
            Route::get('logout', ['App\Http\Controllers\LoginController', 'logout'])->name('logout');
            Route::get('dashboard', ['App\Http\Controllers\Admin\DashboardController', 'dashboard'])->name('dashboard');
        Route::resource('section', 'App\Http\Controllers\Admin\SectionController');
        Route::resource('category', 'App\Http\Controllers\Admin\CategoryController');
        Route::resource('product', 'App\Http\Controllers\Admin\ProductController');
        Route::resource('setting', 'App\Http\Controllers\Admin\SettingController');
    });
});

Route::get('/', ['App\Http\Controllers\IndexController', 'index'])->name('index');
Route::get('/{section}/{category}', ['App\Http\Controllers\IndexController', 'product'])->name('product');
Route::get('/{section}/{category}/{slug}', ['App\Http\Controllers\IndexController', 'productDetail'])->name('product-detail');
Route::get('quote', ['App\Http\Controllers\IndexController', 'quote'])->name('quote');
Route::post('/inquiry/whatsapp', ['App\Http\Controllers\IndexController', 'whatsapp'])->name('inquiry.whatsapp');
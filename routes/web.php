<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['guest', 'disableBack', 'disableRedirect'])->group(function () {
    Route::get('login', ['App\Http\Controllers\AuthController', 'login'])->name('login');
    Route::post('login', ['App\Http\Controllers\AuthController', 'postLogin'])->name('post-login');
    Route::get('register', ['App\Http\Controllers\AuthController', 'register'])->name('register');
    Route::post('register', ['App\Http\Controllers\AuthController', 'postRegister'])->name('post-register');
    Route::get('verify', ['App\Http\Controllers\AuthController', 'verify'])->name('verify');
    Route::get('forgot-password', ['App\Http\Controllers\AuthController', 'forgotPassword'])->name('forgot-password');
    Route::post('forgot-password', ['App\Http\Controllers\AuthController', 'postForgotPassword'])->name('post-forgot-password');
    Route::get('reset-password', ['App\Http\Controllers\AuthController', 'resetPassword'])->name('reset-password');
    Route::post('reset-password', ['App\Http\Controllers\AuthController', 'postResetPassword'])->name('post-reset-password');
});
    
Route::middleware(['auth', 'disableBack', 'user'])->group(function () {
    Route::get('logout', ['App\Http\Controllers\AuthController', 'logout'])->name('logout');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['guest', 'disableBack', 'disableRedirect'])->group(function () {
        Route::get('login', ['App\Http\Controllers\Admin\AuthController', 'login'])->name('login');
        Route::post('login', ['App\Http\Controllers\Admin\AuthController', 'postLogin'])->name('post-login');
    });

    Route::middleware(['auth', 'disableBack', 'admin'])->group(function () {
        Route::get('logout', ['App\Http\Controllers\Admin\AuthController', 'logout'])->name('logout');

        Route::get('dashboard', ['App\Http\Controllers\Admin\DashboardController', 'dashboard'])->name('dashboard');
        Route::resource('user', 'App\Http\Controllers\Admin\UserController');
        Route::post('user/verify/{id}', ['App\Http\Controllers\Admin\UserController', 'verify'])->name('user.verify');
        Route::resource('game', 'App\Http\Controllers\Admin\GameController');
        Route::resource('widget', 'App\Http\Controllers\Admin\WidgetController');
        Route::resource('digital-product', 'App\Http\Controllers\Admin\DigitalProductController');
        Route::resource('section', 'App\Http\Controllers\Admin\SectionController');
        Route::resource('category', 'App\Http\Controllers\Admin\CategoryController');
        Route::resource('product', 'App\Http\Controllers\Admin\ProductController');
        Route::resource('inquiry', 'App\Http\Controllers\Admin\InquiryController');
        Route::resource('service', 'App\Http\Controllers\Admin\ServiceController');
        Route::resource('partnership', 'App\Http\Controllers\Admin\PartnershipController');
        Route::resource('setting', 'App\Http\Controllers\Admin\SettingController');
    });
});

Route::get('/', ['App\Http\Controllers\IndexController', 'index'])->name('index');
Route::get('/{section}', ['App\Http\Controllers\IndexController', 'section'])->name('section');
Route::get('/{section}/{category}', ['App\Http\Controllers\IndexController', 'product'])->name('product');
Route::get('/{section}/{category}/{slug}', ['App\Http\Controllers\IndexController', 'productDetail'])->name('product-detail');
Route::get('inquiry', ['App\Http\Controllers\IndexController', 'inquiry'])->name('inquiry');
Route::post('/inquiry/submit', ['App\Http\Controllers\IndexController', 'submit'])->name('inquiry.submit');
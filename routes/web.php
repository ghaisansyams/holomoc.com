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
        Route::resource('digital-product-order', 'App\Http\Controllers\Admin\DigitalProductOrderController');
        Route::post('digital-product-order/{id}/approve', ['App\Http\Controllers\Admin\DigitalProductOrderController', 'approve'])->name('digital-product-order.approve');
        Route::resource('game-order', 'App\Http\Controllers\Admin\GameOrderController');
        Route::post('game-order/{id}/approve', ['App\Http\Controllers\Admin\GameOrderController', 'approve'])->name('game-order.approve');
        Route::resource('game-rent', 'App\Http\Controllers\Admin\GameRentController');
        Route::post('game-rent/{id}/approve', ['App\Http\Controllers\Admin\GameRentController', 'approve'])->name('game-rent.approve');
        Route::resource('section', 'App\Http\Controllers\Admin\SectionController');
        Route::resource('category', 'App\Http\Controllers\Admin\CategoryController');
        Route::resource('product', 'App\Http\Controllers\Admin\ProductController');
        Route::resource('inquiry', 'App\Http\Controllers\Admin\InquiryController');
        Route::resource('service', 'App\Http\Controllers\Admin\ServiceController');
        Route::resource('partnership', 'App\Http\Controllers\Admin\PartnershipController');
        Route::resource('setting', 'App\Http\Controllers\Admin\SettingController');
    });
});

Route::get('/game-rent', ['App\Http\Controllers\GameController', 'gameRent'])->name('game-rent');
Route::get('/game-checkout', ['App\Http\Controllers\GameController', 'gameCheckout'])->name('game-checkout');
Route::post('/game-order', ['App\Http\Controllers\GameController', 'gameOrder'])->name('game-order');
Route::get('/game-order/{orderNumber}', ['App\Http\Controllers\GameController', 'gameOrderDetail'])->name('game-order-detail')->where('orderNumber', 'G-[0-9]+-[A-Z0-9]+');
Route::get('/history/game-order', ['App\Http\Controllers\GameController', 'gameOrderHistory'])
        ->name('game-order-history');

Route::get('/digital-product-checkout', ['App\Http\Controllers\IndexController', 'digitalProductCheckout'])->name('digital-product-checkout');
Route::post('/digital-product-order', ['App\Http\Controllers\IndexController', 'digitalProductOrder'])->name('digital-product-order');
Route::get('/my-orders', ['App\Http\Controllers\IndexController', 'orderHistory'])
        ->name('digital-product-order.history');
    
Route::get('/digital-product-order/{orderNumber}', ['App\Http\Controllers\IndexController', 'viewOrder'])
    ->name('digital-product-order.view')
    ->where('orderNumber', 'DP-[0-9]+-[A-Z0-9]+');

Route::get('/digital-product-order/{orderNumber}/download', ['App\Http\Controllers\IndexController', 'downloadProduct'])
    ->name('digital-product-order.download')
    ->where('orderNumber', 'DP-[0-9]+-[A-Z0-9]+');


Route::get('inquiry', ['App\Http\Controllers\IndexController', 'inquiry'])->name('inquiry');
Route::post('/inquiry/submit', ['App\Http\Controllers\IndexController', 'submit'])->name('inquiry.submit');
Route::get('/', ['App\Http\Controllers\IndexController', 'index'])->name('index');
Route::get('/games', ['App\Http\Controllers\IndexController', 'games'])->name('games');
Route::get('/game/{slug}', ['App\Http\Controllers\IndexController', 'gameDetail'])->name('game.detail');
Route::get('/digital-products', ['App\Http\Controllers\IndexController', 'digitalProducts'])->name('digital-products');
Route::get('/digital-product/{slug}', ['App\Http\Controllers\IndexController', 'digitalProductDetail'])->name('digital-product.detail');
Route::get('/{section}', ['App\Http\Controllers\IndexController', 'section'])->name('section');
Route::get('/{section}/{category}', ['App\Http\Controllers\IndexController', 'product'])->name('product');
Route::get('/{section}/{category}/{slug}', ['App\Http\Controllers\IndexController', 'productDetail'])->name('product-detail');
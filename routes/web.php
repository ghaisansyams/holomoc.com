<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['guest', 'disableBack', 'disableRedirect'])->group(function () {
    Route::get('/google/redirect', ['App\Http\Controllers\AuthController', 'redirectToGoogle'])->name('google.redirect');
    Route::get('/google/callback', ['App\Http\Controllers\AuthController', 'handleGoogleCallback'])->name('google.callback');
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

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['guest', 'disableBack', 'disableRedirect'])->group(function () {
        Route::get('login', ['App\Http\Controllers\Admin\AuthController', 'login'])->name('login');
        Route::post('login', ['App\Http\Controllers\Admin\AuthController', 'postLogin'])->middleware('throttle:10,1')->name('post-login');
    });

    Route::middleware(['auth', 'disableBack', 'admin'])->group(function () {
        Route::get('logout', ['App\Http\Controllers\Admin\AuthController', 'logout'])->name('logout');

        Route::get('dashboard', ['App\Http\Controllers\Admin\DashboardController', 'dashboard'])->name('dashboard');

        // CMS: documents (home, nav, brand, contact), media library, product microsite builder
        Route::get('cms', ['App\Http\Controllers\Admin\CmsController', 'index'])->name('cms.index');
        Route::get('cms/{key}', ['App\Http\Controllers\Admin\CmsController', 'edit'])->name('cms.edit');
        Route::post('cms/{key}/save', ['App\Http\Controllers\Admin\CmsController', 'save'])->name('cms.save');
        Route::post('cms/{key}/publish', ['App\Http\Controllers\Admin\CmsController', 'publish'])->name('cms.publish');
        Route::post('cms/{key}/discard', ['App\Http\Controllers\Admin\CmsController', 'discard'])->name('cms.discard');
        Route::post('cms/{key}/unpublish', ['App\Http\Controllers\Admin\CmsController', 'unpublish'])->name('cms.unpublish');

        Route::get('translations', ['App\Http\Controllers\Admin\TranslationController', 'index'])->name('translations.index');
        Route::patch('translations/{type}/{id}', ['App\Http\Controllers\Admin\TranslationController', 'update'])->whereNumber('id')->name('translations.update');
        Route::get('media', ['App\Http\Controllers\Admin\MediaController', 'index'])->name('media.index');
        Route::get('media/list', ['App\Http\Controllers\Admin\MediaController', 'list'])->name('media.list');
        Route::post('media', ['App\Http\Controllers\Admin\MediaController', 'store'])->name('media.store');
        Route::post('media/embed', ['App\Http\Controllers\Admin\MediaController', 'embed'])->name('media.embed');
        Route::get('media/{media}', ['App\Http\Controllers\Admin\MediaController', 'show'])->name('media.show');
        Route::patch('media/{media}', ['App\Http\Controllers\Admin\MediaController', 'update'])->name('media.update');
        Route::post('media/{media}/replace', ['App\Http\Controllers\Admin\MediaController', 'replace'])->name('media.replace');
        Route::delete('media/{media}', ['App\Http\Controllers\Admin\MediaController', 'destroy'])->name('media.destroy');

        Route::get('product/{product}/microsite', ['App\Http\Controllers\Admin\MicrositeController', 'edit'])->whereNumber('product')->name('product.microsite');
        Route::post('product/{product}/microsite/save', ['App\Http\Controllers\Admin\MicrositeController', 'saveDraft'])->whereNumber('product')->name('product.microsite.save');
        Route::post('product/{product}/microsite/publish', ['App\Http\Controllers\Admin\MicrositeController', 'publish'])->whereNumber('product')->name('product.microsite.publish');
        Route::post('product/{product}/microsite/discard', ['App\Http\Controllers\Admin\MicrositeController', 'discard'])->whereNumber('product')->name('product.microsite.discard');
        Route::post('product/{product}/settings', ['App\Http\Controllers\Admin\MicrositeController', 'settings'])->whereNumber('product')->name('product.settings');
        Route::get('/game/equipments', ['App\Http\Controllers\Admin\GameController', 'getEquipments'])->name('game.equipments');
        Route::resource('game', 'App\Http\Controllers\Admin\GameController');
        Route::resource('article', 'App\Http\Controllers\Admin\ArticleController');
        Route::post('article/{article}/publish', ['App\Http\Controllers\Admin\ArticleController', 'publish'])->name('article.publish');
        Route::resource('user', 'App\Http\Controllers\Admin\UserController');
        Route::post('user/verify/{id}', ['App\Http\Controllers\Admin\UserController', 'verify'])->name('user.verify');
        Route::resource('widget', 'App\Http\Controllers\Admin\WidgetController');
        Route::resource('digital-product', 'App\Http\Controllers\Admin\DigitalProductController');
        Route::resource('digital-product-order', 'App\Http\Controllers\Admin\DigitalProductOrderController');
        Route::post('digital-product-order/{id}/approve', ['App\Http\Controllers\Admin\DigitalProductOrderController', 'approve'])->name('digital-product-order.approve');
        Route::resource('game-order', 'App\Http\Controllers\Admin\GameOrderController');
        Route::post('game-order/{id}/approve', ['App\Http\Controllers\Admin\GameOrderController', 'approve'])->name('game-order.approve');
        Route::resource('game-rent', 'App\Http\Controllers\Admin\GameRentController');
        Route::post('game-rent/{id}/approve', ['App\Http\Controllers\Admin\GameRentController', 'approve'])->name('game-rent.approve');
        Route::get('section/order-list', ['App\Http\Controllers\Admin\SectionController', 'orderList'])->name('section.order-list');
        Route::post('section/reorder', ['App\Http\Controllers\Admin\SectionController', 'reorder'])->name('section.reorder');
        Route::resource('section', 'App\Http\Controllers\Admin\SectionController');
        Route::get('category/order-list', ['App\Http\Controllers\Admin\CategoryController', 'orderList'])->name('category.order-list');
        Route::post('category/reorder', ['App\Http\Controllers\Admin\CategoryController', 'reorder'])->name('category.reorder');
        Route::resource('category', 'App\Http\Controllers\Admin\CategoryController');
        Route::resource('product', 'App\Http\Controllers\Admin\ProductController');
        Route::resource('equipment', 'App\Http\Controllers\Admin\EquipmentController');
        Route::resource('inquiry', 'App\Http\Controllers\Admin\InquiryController');
        Route::post('inquiry/verify/{id}', ['App\Http\Controllers\Admin\InquiryController', 'verify'])->name('inquiry.verify');
        Route::resource('service', 'App\Http\Controllers\Admin\ServiceController');
        Route::resource('partnership', 'App\Http\Controllers\Admin\PartnershipController');
        Route::resource('setting', 'App\Http\Controllers\Admin\SettingController');
    });
});

Route::middleware(['auth', 'disableBack', 'user'])->group(function () {
    Route::get('profile', ['App\Http\Controllers\ProfileController', 'profile'])->name('profile');
    Route::post('profile-post', ['App\Http\Controllers\ProfileController', 'profilePost'])->name('profile-post');
    Route::get('logout', ['App\Http\Controllers\AuthController', 'logout'])->name('logout');

    Route::get('/digital-product-checkout', ['App\Http\Controllers\DigitalProductController', 'digitalProductCheckout'])->name('digital-product-checkout');
    Route::post('/digital-product-checkout-post', ['App\Http\Controllers\DigitalProductController', 'digitalProductCheckoutPost'])->name('digital-product-checkout-post');
    Route::get('/history/digital-product-order', ['App\Http\Controllers\DigitalProductController', 'digitalProductOrderHistory'])->name('digital-product-order-history');
    Route::get('/history/digital-product-order/{orderNumber}', ['App\Http\Controllers\DigitalProductController', 'digitalProductOrderDetail'])->name('digital-product-order-detail')->where('orderNumber', 'DP-[0-9]+-[A-Z0-9]+');;
    Route::delete('/history/digital-product-order/{id}', ['App\Http\Controllers\DigitalProductController', 'digitalProductOrderDestroy'])->name('digital-product-order-destroy');

    Route::get('/game-checkout', ['App\Http\Controllers\GameController', 'gameCheckout'])->name('game-checkout');
    Route::post('/game-checkout-post', ['App\Http\Controllers\GameController', 'gameCheckoutPost'])->name('game-checkout-post');
    Route::get('/history/game-order', ['App\Http\Controllers\GameController', 'gameOrderHistory'])->name('game-order-history');
    Route::get('/history/game-order/{orderNumber}', ['App\Http\Controllers\GameController', 'gameOrderDetail'])->name('game-order-detail')->where('orderNumber', 'G-[0-9]+-[A-Z0-9]+');;
    Route::delete('/history/game-order/{id}', ['App\Http\Controllers\GameController', 'gameOrderDestroy'])->name('game-order-destroy');

    Route::get('/game-rent', ['App\Http\Controllers\GameController', 'gameRent'])->name('game-rent');
    Route::post('/game-rent-post', ['App\Http\Controllers\GameController', 'gameRentPost'])->name('game-rent-post');
    Route::get('/history/game-rent', ['App\Http\Controllers\GameController', 'gameRentHistory'])->name('game-rent-history');
    Route::get('/history/game-rent/{orderNumber}', ['App\Http\Controllers\GameController', 'gameRentDetail'])->name('game-rent-detail')->where('orderNumber', 'G-[0-9]+-[A-Z0-9]+');;
    Route::delete('/history/game-rent/{id}', ['App\Http\Controllers\GameController', 'gameRentDestroy'])->name('game-rent-destroy');
});

Route::get('/digital-products', ['App\Http\Controllers\DigitalProductController', 'digitalProducts'])->name('digital-products');
Route::get('/digital-product/{slug}', ['App\Http\Controllers\DigitalProductController', 'digitalProductDetail'])->name('digital-product-detail');

Route::get('/games', ['App\Http\Controllers\GameController', 'games'])->name('games');
Route::get('/game/{slug}', ['App\Http\Controllers\GameController', 'gameDetail'])->name('game-detail');

Route::get('/equipments', ['App\Http\Controllers\EquipmentController', 'equipments'])->name('equipments');
Route::get('/equipment/{slug}', ['App\Http\Controllers\EquipmentController', 'equipmentDetail'])->name('equipment-detail');

Route::get('/all-products', ['App\Http\Controllers\CatalogController', 'allProducts'])->name('all-products');
Route::get('/portfolio', ['App\Http\Controllers\CatalogController', 'portfolio'])->name('portfolio');
Route::get('/about-us', ['App\Http\Controllers\CatalogController', 'about'])->name('about');
Route::get('/articles', ['App\Http\Controllers\CatalogController', 'articles'])->name('articles');
Route::get('/article/{slug}', ['App\Http\Controllers\CatalogController', 'article'])->name('article-detail');
Route::get('/lang/{locale}', ['App\Http\Controllers\CatalogController', 'lang'])->whereIn('locale', ['en', 'id'])->name('lang');
Route::get('/cms-preview/{mode}', ['App\Http\Controllers\CatalogController', 'preview'])->whereIn('mode', ['on', 'off'])->middleware('auth')->name('cms-preview');

Route::post('/chat', ['App\Http\Controllers\ChatController', 'send'])->middleware('throttle:8,1')->name('chat');

Route::get('inquiry', ['App\Http\Controllers\CatalogController', 'inquiry'])->name('inquiry');
Route::post('/inquiry/submit', ['App\Http\Controllers\IndexController', 'submit'])->name('inquiry-submit');

Route::get('/clients', ['App\Http\Controllers\CatalogController', 'clients'])->name('clients');
Route::get('/art/{kind}/{variant}/{seed}.svg', ['App\Http\Controllers\CatalogController', 'art'])->where('seed', '[A-Za-z0-9._~-]+')->name('art');

Route::get('/', ['App\Http\Controllers\CatalogController', 'index'])->name('index');
Route::get('/{section}', ['App\Http\Controllers\CatalogController', 'sections'])->name('sections');
Route::get('/{section}/{category}', ['App\Http\Controllers\CatalogController', 'category'])->name('products');
Route::get('/{section}/{category}/{slug}', ['App\Http\Controllers\CatalogController', 'productDetail'])->name('product-detail');

<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('main');

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/catalog/item/{id}', [CatalogController::class, 'card'])->name('catalog.card');
Route::get('/catalog/{group:slug}', [CatalogController::class, 'group'])->name('catalog.group');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

Route::get('/about', [AboutController::class, 'index'])->name('about.index');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

Route::get('/basket', [BasketController::class, 'index'])->name('basket.index');

//Route::middleware('auth')->group(function () {
//    Route::get('/cart', [BasketController::class, 'index'])->name('cart.index');
//    Route::post('/cart/add', [BasketController::class, 'addToCart'])->name('cart.add');
//    Route::delete('/cart/{cartItemId}', [BasketController::class, 'removeFromCart'])->name('cart.remove');
//});

Route::middleware(['throttle:60,1', 'session.fingerprint'])->group(function () {
    Route::post('/cart/add', [BasketController::class, 'addToCart'])
        ->middleware('cart.rate')
        ->name('cart.add');

    Route::patch('/cart/update/{cartItemId}', [BasketController::class, 'updateQuantity'])
        ->name('cart.update');

    Route::delete('/cart/{cartItemId}', [BasketController::class, 'removeFromCart'])
        ->name('cart.remove');
});

Route::get('/search', [ShopController::class, 'search'])
    ->name('main.search');

Route::get('/profile', [ProfileController::class, 'index'])
    ->name('profile')
    ->middleware('auth');

// страница логина
Route::get('/login', [ProfileController::class, 'showLoginForm'])
    ->name('login');

// обработка логина
Route::post('/login', [ProfileController::class, 'login'])
    ->name('login.post');

// logout
Route::post('/logout', [ProfileController::class, 'logout'])
    ->name('logout');

Route::get('/register', [ProfileController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [ProfileController::class, 'register'])
    ->name('register.post');


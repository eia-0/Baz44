<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

// Главная страница - список товаров (доступна всем)
Route::get('/', [ProductController::class, 'index'])->name('home');

// Просмотр отдельного товара (доступен всем)
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Поиск товаров
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

// Аутентификация (доступна всем)
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Фильтрация по категориям (доступна всем)
Route::get('/category/{categoryId}', [ProductController::class, 'byCategory'])->name('products.byCategory');

// ЗАЩИЩЕННЫЕ МАРШРУТЫ (только для авторизованных пользователей)
Route::middleware(['auth'])->group(function () {
    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Заказы
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
});

// АДМИН МАРШРУТЫ (проверка роли в контроллере)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::put('/orders/{order}/status', [AdminController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::put('/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.users.updateRole');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
});

// МАРШРУТЫ ПРОДАВЦА (проверка роли в контроллере)
Route::middleware(['auth'])->prefix('seller')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('seller.dashboard');
    Route::get('/orders', [SellerController::class, 'orders'])->name('seller.orders');
    Route::put('/orders/{order}/status', [SellerController::class, 'updateStatus'])->name('seller.orders.updateStatus');
    Route::get('/products', [SellerController::class, 'products'])->name('seller.products');
    Route::get('/products/create', [SellerController::class, 'createProduct'])->name('seller.products.create');
    Route::post('/products', [SellerController::class, 'storeProduct'])->name('seller.products.store');
    Route::get('/products/{id}/edit', [SellerController::class, 'editProduct'])->name('seller.products.edit');
    Route::put('/products/{id}', [SellerController::class, 'updateProduct'])->name('seller.products.update');
});
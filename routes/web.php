<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

// Master
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/', [AuthController::class, 'authenticate']);

Route::middleware(['auth'])->group(function () {
	Route::post('logout', [AuthController::class, 'logout'])->name('logout');
	Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

	// Profile
	Route::get('profile', [ProfileController::class, 'index'])->name('profile');
	Route::put('profile/ganti-password/{id}', [ProfileController::class, 'changePassword'])->name('profile.ganti-password');
	Route::put('profile/update-profile/{id}', [ProfileController::class, 'updateProfile'])->name('profile.update-profile');

	// User
	Route::prefix('users')->name('users.')->group(function () {
		Route::match(['get', 'post'], '/', [UserController::class, 'index'])->name('index');
		Route::get('create', [UserController::class, 'create'])->name('create');
		Route::post('store', [UserController::class, 'store'])->name('store');
		Route::get('{user}/edit', [UserController::class, 'edit'])->name('edit');
		Route::put('{user}', [UserController::class, 'update'])->name('update');
		Route::delete('{user}', [UserController::class, 'destroy'])->name('destroy');
	});

	// Category
	Route::prefix('categories')->name('categories.')->group(function () {
		Route::match(['get', 'post'], '/', [CategoryController::class, 'index'])->name('index');
		Route::get('create', [CategoryController::class, 'create'])->name('create');
		Route::post('store', [CategoryController::class, 'store'])->name('store');
		Route::get('{category}/edit', [CategoryController::class, 'edit'])->name('edit');
		Route::put('{category}', [CategoryController::class, 'update'])->name('update');
		Route::delete('{category}', [CategoryController::class, 'destroy'])->name('destroy');
	});

	// Product
	Route::prefix('products')->name('products.')->group(function () {
		Route::match(['get', 'post'], '/', [ProductController::class, 'index'])->name('index');
		Route::get('create', [ProductController::class, 'create'])->name('create');
		Route::post('store', [ProductController::class, 'store'])->name('store');
		Route::get('{product}/edit', [ProductController::class, 'edit'])->name('edit');
		Route::put('{product}', [ProductController::class, 'update'])->name('update');
		Route::delete('{product}', [ProductController::class, 'destroy'])->name('destroy');
	});

	// Order
	Route::prefix('orders')->name('orders.')->group(function () {
		Route::match(['get', 'post'], '/', [OrderController::class, 'index'])->name('index');
		Route::get('create', [OrderController::class, 'create'])->name('create');
		Route::post('store', [OrderController::class, 'store'])->name('store');
		Route::get('{order}/show', [OrderController::class, 'show'])->name('show');
	});
});

<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Advertiser\CarManagementController;
use App\Http\Controllers\Advertiser\BookingManagementController;
use App\Http\Controllers\Advertiser\PurchaseManagementController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarController::class, 'index'])->name('home');
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show')->whereNumber('car');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.submit');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'send'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/account', [AccountController::class, 'dashboard'])->name('account.dashboard');
    Route::get('/account/profile', [AccountController::class, 'edit'])->name('account.profile');
    Route::put('/account/profile', [AccountController::class, 'update'])->name('account.update');
    Route::put('/account/password', [AccountController::class, 'password'])->name('account.password');
    Route::get('/account/notifications', [AccountController::class, 'notifications'])->name('account.notifications');
    Route::post('/account/notifications/{id}/read', [AccountController::class, 'markRead'])->name('account.notifications.read');
    Route::get('/account/favorites', [AccountController::class, 'favorites'])->name('favorites.index');
    Route::post('/cars/{car}/favorite', [AccountController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::get('/account/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/cars/{car}/bookings', [BookingController::class, 'store'])->middleware('throttle:contact')->name('bookings.store');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/account/purchase-requests', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::post('/cars/{car}/purchase-requests', [PurchaseController::class, 'store'])->middleware('throttle:contact')->name('purchases.store');
    Route::patch('/purchase-requests/{purchase}/cancel', [PurchaseController::class, 'cancel'])->name('purchases.cancel');
    Route::post('/cars/{car}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

Route::middleware(['auth', 'active', 'role:advertiser'])->prefix('advertiser')->name('advertiser.')->group(function () {
    Route::get('/cars', [CarManagementController::class, 'index'])->name('cars.index');
    Route::get('/cars/create', [CarManagementController::class, 'create'])->name('cars.create');
    Route::post('/cars', [CarManagementController::class, 'store'])->name('cars.store');
    Route::get('/cars/{car}/edit', [CarManagementController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{car}', [CarManagementController::class, 'update'])->name('cars.update');
    Route::patch('/cars/{car}/archive', [CarManagementController::class, 'archive'])->name('cars.archive');
    Route::patch('/cars/{car}/reactivate', [CarManagementController::class, 'reactivate'])->name('cars.reactivate');
    Route::patch('/cars/{car}/sold', [CarManagementController::class, 'sold'])->name('cars.sold');
    Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings');
    Route::patch('/bookings/{booking}', [BookingManagementController::class, 'update'])->name('bookings.update');
    Route::get('/purchases', [PurchaseManagementController::class, 'index'])->name('purchases');
    Route::patch('/purchases/{purchase}', [PurchaseManagementController::class, 'update'])->name('purchases.update');
});

Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/cars', [AdminController::class, 'cars'])->name('cars');
    Route::patch('/cars/{car}', [AdminController::class, 'moderate'])->name('cars.moderate');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
});

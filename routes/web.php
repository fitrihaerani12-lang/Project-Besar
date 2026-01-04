<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\User\CategoryController as UserCategoryController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

// ===========================
// PUBLIC ROUTES
// ===========================
Route::get('/', function () {
    return view('landing_page.index');
})->name('landing');

// ===========================
// AUTHENTICATED USER ROUTES
// ===========================
Route::middleware(['auth', 'verified'])->group(function () {

    // User Dashboard (default dashboard)
    Route::get('/dashboard', [UserProductController::class, 'index'])->name('dashboard');

    // Profile Management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // Admin Routes - Protected by admin middleware
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', AdminProductController::class);
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update']);
    });

    // User Routes
    Route::prefix('user')->name('user.')->group(function () {
        // Products (Read-Only for Users)
        Route::resource('products', UserProductController::class)->only(['show']);
        Route::resource('categories', UserCategoryController::class);

        // Shopping Cart
        Route::prefix('cart')->name('cart.')->group(function () {
            Route::get('/', [CartController::class, 'index'])->name('index');
            Route::post('/', [CartController::class, 'store'])->name('store');
            Route::put('/{id}', [CartController::class, 'update'])->name('update');
            Route::delete('/{id}', [CartController::class, 'destroy'])->name('destroy');
        });

        // Checkout & Orders
        Route::prefix('checkout')->name('checkout.')->group(function () {
            Route::get('/', [OrderController::class, 'checkout'])->name('index');
            Route::post('/', [OrderController::class, 'store'])->name('store');
        });

        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/{id}', [OrderController::class, 'show'])->name('show');
        });
    });
});

require __DIR__ . '/auth.php';

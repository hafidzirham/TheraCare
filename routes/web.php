<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CheckoutBuyNowController;
use App\Http\Controllers\Customer\OrderCustomerController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Customer\VendorApplicationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Vendor\VendorProductController;
use App\Http\Controllers\Vendor\VendorOrderController;
use App\Http\Controllers\Vendor\VendorFeedbackController;
use App\Http\Controllers\Admin\VendorListController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\Admin\AdminOrderController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cities', [CityController::class, 'list'])->name('cities.list');
Route::get('products/{product}', [ProductController::class, 'show'])->name('product-detail');
Route::get('/search', [ProductSearchController::class, 'search'])->name('product-search');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('forgot');
    Route::post('/forgot-password', [AuthController::class, 'forgot']);
});

// Auth Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Customer
    Route::prefix('customer')->name('customer.')->group(function () {
        // Cart
        Route::get('cart', [CartController::class, 'index'])->name('cart');
        Route::post('cart/add', [CartController::class, 'add'])->name('cart.add');
        Route::delete('cart/item/{item}', [CartController::class, 'removeItem'])->name('cart.remove');

        // Checkout
        // CART Checkout
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        // BUY NOW Checkout
        Route::get('/checkout/buynow/{product}', [CheckoutBuyNowController::class, 'show'])
            ->name('checkout.buynow.form');

        Route::post('/checkout/buynow/{product}', [CheckoutBuyNowController::class, 'process'])
            ->name('checkout.buynow.process');

        Route::get('/orders', [OrderCustomerController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}',[OrderCustomerController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/cancel', [OrderCustomerController::class, 'cancel'])->name('orders.cancel');
        Route::post('/orders/{order}/feedback', [OrderCustomerController::class, 'storeFeedback'])->name('orders.feedback.store');

        Route::get('profile', [CustomerProfileController::class, 'index'])->name('profile');
        Route::post('profile/update', [CustomerProfileController::class, 'update'])->name('profile.update');

        Route::get('profile/apply', [VendorApplicationController::class, 'create'])->name('profile.apply');
        Route::post('profile/apply', [VendorApplicationController::class, 'store'])->name('profile.apply.store');

    });

    // Admin
    Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserManagementController::class);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('orders', AdminOrderController::class)->except(['create', 'edit']);
        Route::get('vendors', [VendorListController::class, 'index'])->name('vendors');
        Route::post('vendors/approve/{id}', [VendorListController::class, 'approve'])->name('vendors.approve');
        Route::post('vendors/reject/{id}', [VendorListController::class, 'reject'])->name('vendors.reject');
        Route::put('vendors/update-status/{id}', [VendorListController::class, 'updateStatus'])->name('vendors.updateStatus');
        Route::delete('vendors/{id}', [VendorListController::class, 'destroy'])->name('vendors.destroy');
    });

    // Vendor
    Route::prefix('vendor')->name('vendor.')->middleware('isVendor')->group(function () {
        Route::get('dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', VendorProductController::class);
        Route::resource('orders', VendorOrderController::class);
        Route::post('orders/{order}/update-status', [VendorOrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::resource('feedbacks', VendorFeedbackController::class)->only(['index', 'show']);
        Route::put('feedbacks/{feedback}/reply', [VendorFeedbackController::class, 'reply'])->name('feedbacks.reply');
    });
});

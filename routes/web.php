<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\TableController; // <-- TAMBAHKAN INI
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Customer\ReviewController;


// Rute untuk menampilkan menu berdasarkan QR Code meja
Route::get('/meja/{table}', [MenuController::class, 'show'])->name('customer.menu.show');
// Rute untuk filter kategori
Route::get('/meja/{table}/category/{category?}', [MenuController::class, 'show'])->name('customer.menu.category');

// --- Rute untuk Keranjang (Cart) ---
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// --- Rute untuk Checkout/Order ---
Route::post('/order/checkout', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/show/{order}', [OrderController::class, 'show'])->name('order.show');

// --- Rute untuk Reviews ---
Route::middleware('auth')->group(function () {
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});


// --- (TAMBAHKAN INI) ---
// Rute API untuk mengecek status order (untuk polling)
Route::get('/api/order/status/{order}', [OrderController::class, 'checkStatus'])
    ->name('order.check_status');


Route::get('/', function () {
    return view('welcome'); // Halaman landing page
});

Route::get('/dashboard', [AdminDashboardController::class, 'showOrders'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- (TAMBAHKAN INI) ---
    // Rute khusus untuk daftar order (sama dengan /dashboard)
    Route::get('/admin/orders', [AdminDashboardController::class, 'showOrders'])
        ->name('admin.orders');

    Route::get('/admin/orders/{order}', [AdminDashboardController::class, 'showOrderDetail'])
        ->name('admin.orders.show');

    // Rute untuk MEMPROSES konfirmasi pembayaran (Kasir)
    Route::post('/admin/orders/{order}/confirm-payment', [AdminDashboardController::class, 'confirmPayment'])
        ->name('admin.orders.confirm_payment');

    // Grup Rute KHUSUS ADMIN
    Route::middleware(['auth', 'role:admin'])->name('admin.')->prefix('admin')->group(function () {
        // Rute untuk CRUD Produk (Menu)
        Route::resource('products', ProductController::class);

        // --- (TAMBAHKAN INI) ---
        // Rute untuk CRUD Meja
        Route::resource('tables', TableController::class);

        // Rute untuk CRUD Discounts
        Route::resource('discounts', DiscountController::class);

        // Rute untuk CRUD Promotions
        Route::resource('promotions', PromotionController::class);
    });


    Route::get('/admin/kitchen', [AdminDashboardController::class, 'showKitchen'])
        ->name('admin.kitchen');


    Route::post('/admin/orders/{order}/update-status', [AdminDashboardController::class, 'updateStatus'])
        ->name('admin.orders.update_status');


});

require __DIR__ . '/auth.php';

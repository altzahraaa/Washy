<?php

use App\Http\Controllers\ProfileController;

// --- IMPORT CONTROLLER ADMIN ---
use App\Http\Controllers\Admin\TransactionController as AdminTransaction;
use App\Http\Controllers\Admin\ServiceController as AdminService;
use App\Http\Controllers\Admin\PointShopController as AdminShop;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController as AdminUser; // Gunakan alias AdminUser

// --- IMPORT CONTROLLER CUSTOMER ---
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\PointShopController as CustomerShop;

// --- IMPORT LAINNYA ---
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Callback Midtrans (Di luar Middleware Auth agar bisa diakses Server Midtrans)
Route::post('/midtrans-callback', [AdminUser::class, 'handleNotification'])->name('midtrans.callback');

// GROUP UTAMA (LOGIN REQUIRED)
Route::middleware(['auth'])->group(function () {

    // --- 1. PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- 2. DASHBOARD ---
    // Perbaikan: Tambahkan name 'customer.dashboard' agar sinkron dengan pemanggilan di aplikasi
    Route::get('/dashboard', [AdminUser::class, 'customerDashboard'])->name('customer.dashboard');


    // --- 3. FITUR CUSTOMER ---
    // A. Booking
    Route::get('/booking/new', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

    // B. Pembayaran VIP Midtrans
    Route::get('/vip-success', [AdminUser::class, 'paymentSuccess'])->name('vip.success');

    // C. Point Shop (Customer Side)
    Route::get('/point-shop', [CustomerShop::class, 'index'])->name('point.shop');
    Route::post('/point-shop/{id}/redeem', [CustomerShop::class, 'redeem'])->name('point.redeem');
    Route::get('/my-vouchers', [CustomerShop::class, 'myVouchers'])->name('customer.vouchers');


    // --- 4. GROUP KHUSUS ADMIN ---
    Route::middleware([RoleMiddleware::class . ':admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // CRUD Services
            Route::resource('services', AdminService::class);

            // CRUD Point Shop
            Route::resource('point-shop', AdminShop::class);

            // Transaksi Laundry
            Route::get('/transactions', [AdminTransaction::class, 'index'])->name('transactions');
            Route::put('/transactions/{id}', [AdminTransaction::class, 'updateStatus'])->name('transactions.update');

            // Manajemen User
            Route::get('/users', [AdminUser::class, 'index'])->name('users.index');
            Route::post('/users', [AdminUser::class, 'store'])->name('users.store');
            Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->name('users.destroy');

            // Laporan
            Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });

});

require __DIR__.'/auth.php';

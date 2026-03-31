<?php

use App\Http\Controllers\ProfileController;

// --- IMPORT CONTROLLER ADMIN ---
use App\Http\Controllers\Admin\TransactionController as AdminTransaction;
use App\Http\Controllers\Admin\ServiceController as AdminService;
use App\Http\Controllers\Admin\PointShopController as AdminShop;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController as AdminUser;

// --- IMPORT CONTROLLER CUSTOMER ---
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\PointShopController as CustomerShop;

// --- IMPORT LAINNYA ---
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// GROUP UTAMA (LOGIN REQUIRED)
Route::middleware(['auth'])->group(function () {

    // --- 1. PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- 2. DASHBOARD ---
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.transactions');
        }

        $transactions = Transaction::where('user_id', $user->id)
                        ->with('service')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('customer.dashboard', compact('transactions'));
    })->name('dashboard');


    // --- 3. FITUR CUSTOMER ---
    // A. Booking
    Route::get('/booking/new', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/join-member', [BookingController::class, 'joinMember'])->name('join.member');

    // B. Point Shop (Customer Side)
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

            // CRUD Point Shop (Management)
            // Perbaikan: Gunakan resource standar agar route store otomatis terdaftar sebagai POST admin.point-shop.store
            Route::resource('point-shop', AdminShop::class);

            // Transaksi Laundry
            Route::get('/transactions', [AdminTransaction::class, 'index'])->name('transactions');
            Route::put('/transactions/{id}', [AdminTransaction::class, 'updateStatus'])->name('transactions.update');

            // Manajemen User
            Route::get('/users', [AdminUser::class, 'index'])->name('users.index');
            Route::post('/users/{id}/toggle-member', [AdminUser::class, 'toggleMember'])->name('users.toggle');
            Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->name('users.destroy');

            // Laporan
            Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });

});

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('lang/{locale}', function (string $locale) {
        session(['locale' => $locale === 'en' ? 'en' : 'ar']);

        return back();
    })->name('lang');

    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware(['auth', 'web.admin'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('books', BookController::class);
        Route::get('/wallets', [\App\Http\Controllers\Admin\WalletController::class, 'index'])->name('wallets');
        Route::post('/wallets/{user}', [\App\Http\Controllers\Admin\WalletController::class, 'charge'])->name('wallets.charge');
Route::get('/wallets/{user}/history', [\App\Http\Controllers\Admin\WalletController::class, 'history'])->name('wallets.history');
        Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports');
        Route::resource('orders', OrderController::class)->only(['index', 'show']);
        Route::patch('orders/{order}/status', [OrderController::class, 'status'])->name('orders.status');
        Route::patch('orders/{order}/payment', [OrderController::class, 'payment'])->name('orders.payment');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    });
});

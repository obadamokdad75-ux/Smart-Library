<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterOtpController;
use App\Http\Middleware\CheckRegisterOtp;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;

  Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('register', [UserController::class, 'register'])->middleware(\App\Http\Middleware\CheckRegisterOtp::class);
Route::middleware('throttle:10,1')->group(function () {
    Route::post('register/send-code', [\App\Http\Controllers\RegisterOtpController::class, 'send']);
    Route::post('register/verify-code', [\App\Http\Controllers\RegisterOtpController::class, 'verify']);
});
Route::post('login', [UserController::class, 'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');


Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show'])
    ->missing(fn () => response()->json(['message' => 'Book not found'], 404));


Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);


Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{book}', [BookController::class, 'update']);
    Route::patch('/books/{book}', [BookController::class, 'update']);
    Route::delete('/books/{book}', [BookController::class, 'destroy']);

    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::patch('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
});
    Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index']);
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus']);
    Route::patch('/orders/{order}/payment', [AdminOrderController::class, 'updatePayment']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}', [\App\Http\Controllers\NotificationController::class, 'read']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/favorites', [\App\Http\Controllers\FavoriteController::class, 'index']);
    Route::post('/favorites/{book}', [\App\Http\Controllers\FavoriteController::class, 'toggle']);
    Route::post('/books/{book}/rating', [\App\Http\Controllers\RatingController::class, 'store']);
});
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin/reports')->group(function () {
    Route::get('/orders', [\App\Http\Controllers\ReportController::class, 'orders']);
    Route::get('/books', [\App\Http\Controllers\ReportController::class, 'books']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show']);
    Route::post('/profile', [\App\Http\Controllers\ProfileController::class, 'update']);
});

Route::middleware('throttle:10,1')->prefix('password')->group(function () {
    Route::post('send-code', [\App\Http\Controllers\PasswordResetController::class, 'sendCode']);
    Route::post('verify-code', [\App\Http\Controllers\PasswordResetController::class, 'verifyCode']);
    Route::post('reset', [\App\Http\Controllers\PasswordResetController::class, 'reset']);
});

Route::middleware('auth:sanctum')->get('/wallet', fn (\Illuminate\Http\Request $request) => response()->json(['balance' => $request->user()->wallet, 'transactions' => \App\Models\WalletTransaction::where('user_id', $request->user()->id)->latest('id')->get(['type', 'amount', 'balance_after', 'order_id', 'created_at'])]));

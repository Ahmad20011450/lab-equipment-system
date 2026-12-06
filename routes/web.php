<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

// صفحات الزائر
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// صفحات لا تفتح إلا بعد تسجيل الدخول
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    $actions = ['index', 'store', 'edit', 'update', 'destroy'];

    Route::resource('devices', DeviceController::class)->only($actions);

    Route::delete('/loans', [LoanController::class, 'destroyAll'])->name('loans.destroyAll');
    Route::patch('/loans/{loan}/return', [LoanController::class, 'giveBack'])->name('loans.return');
    Route::resource('loans', LoanController::class)->only($actions);
});

<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/register',[AuthController::class, 'showReg'])->name('register');
    Route::post('/register',[AuthController::class,'register']);
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/booking', [BookingController::class,'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class,'store'])->name('booking.store');
    Route::post('/review', [ReviewController::class,'store'])->name('review.store');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::patch('/booking/{booking}', [AdminController::class,'updateStatus'])->name('booking.update');
    });
});

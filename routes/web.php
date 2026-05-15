<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MobilAdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;

// ==================
// PUBLIC ROUTES
// ==================
Route::get('/', [MobilController::class, 'index']);

// Booking Routes
Route::resource('bookings', BookingController::class)->except(['edit', 'update']);
// API untuk kalender ketersediaan
Route::get('/bookings/booked-dates/{car_id}', [BookingController::class, 'bookedDates'])->name('bookings.booked-dates');

// ==================
// AUTH ROUTES
// ==================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================
// ADMIN ROUTES
// ==================
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [DashboardController::class, 'bookings'])->name('bookings');
    Route::patch('/bookings/{booking}/status', [DashboardController::class, 'updateBookingStatus'])->name('bookings.status');

    // Mobil
    Route::get('/mobil', [MobilAdminController::class, 'index'])->name('mobil.index');
    Route::post('/mobil', [MobilAdminController::class, 'store'])->name('mobil.store');
    Route::patch('/mobil/{id}', [MobilAdminController::class, 'update'])->name('mobil.update');
    Route::delete('/mobil/{id}', [MobilAdminController::class, 'destroy'])->name('mobil.destroy');
});
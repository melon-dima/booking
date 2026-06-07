<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/booking');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::post('/businesses', [BookingController::class, 'registerBusiness'])->name('businesses.store');
    Route::post('/specialists', [BookingController::class, 'addSpecialist'])->name('specialists.store');
    Route::post('/specialists/{specialist}/schedule', [BookingController::class, 'saveSchedule'])->name('specialists.schedule.store');
    Route::post('/appointments', [BookingController::class, 'bookAppointment'])->name('appointments.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

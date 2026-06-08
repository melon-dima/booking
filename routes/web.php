<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SpecialistController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/booking');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/booking', [DashboardController::class, 'index'])->name('booking.index');
    Route::resource('businesses', BusinessController::class)->except(['show']);
    Route::resource('specialists', SpecialistController::class)->except(['show']);
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/specialists/{specialist}/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/specialists/{specialist}/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

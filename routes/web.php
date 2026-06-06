<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'index'])->name('booking.index');
Route::post('/businesses', [BookingController::class, 'registerBusiness'])->name('businesses.store');
Route::post('/specialists', [BookingController::class, 'addSpecialist'])->name('specialists.store');
Route::post('/specialists/{specialist}/schedule', [BookingController::class, 'saveSchedule'])->name('specialists.schedule.store');
Route::post('/appointments', [BookingController::class, 'bookAppointment'])->name('appointments.store');

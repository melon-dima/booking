<?php

use Illuminate\Support\Facades\Route;
use Src\Modules\Appointment\Http\AppointmentController;
use Src\Modules\Business\Http\BusinessController;
use Src\Modules\Specialist\Http\SpecialistController;
use Src\Modules\User\Http\UserController;
use Src\Modules\WorkDay\Http\WorkDayController;

Route::prefix('businesses')->group(function (): void {
    Route::get('/', [BusinessController::class, 'index']);
    Route::get('/{id}', [BusinessController::class, 'show'])->whereNumber('id');
    Route::post('/', [BusinessController::class, 'store']);
    Route::put('/{id}', [BusinessController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [BusinessController::class, 'destroy'])->whereNumber('id');
});

Route::prefix('specialists')->group(function (): void {
    Route::get('/', [SpecialistController::class, 'index']);
    Route::get('/{id}', [SpecialistController::class, 'show'])->whereNumber('id');
    Route::post('/', [SpecialistController::class, 'store']);
    Route::put('/{id}', [SpecialistController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [SpecialistController::class, 'destroy'])->whereNumber('id');
});

Route::prefix('work-days')->group(function (): void {
    Route::get('/', [WorkDayController::class, 'index']);
    Route::get('/{id}', [WorkDayController::class, 'show'])->whereNumber('id');
    Route::post('/', [WorkDayController::class, 'store']);
    Route::put('/{id}', [WorkDayController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [WorkDayController::class, 'destroy'])->whereNumber('id');
});

Route::prefix('appointments')->group(function (): void {
    Route::get('/', [AppointmentController::class, 'index']);
    Route::get('/{id}', [AppointmentController::class, 'show'])->whereNumber('id');
    Route::post('/', [AppointmentController::class, 'store']);
    Route::put('/{id}', [AppointmentController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [AppointmentController::class, 'destroy'])->whereNumber('id');
});

Route::prefix('users')->group(function (): void {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/{id}', [UserController::class, 'show'])->whereNumber('id');
    Route::post('/', [UserController::class, 'store']);
    Route::put('/{id}', [UserController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [UserController::class, 'destroy'])->whereNumber('id');
});

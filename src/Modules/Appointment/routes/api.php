<?php

use Illuminate\Support\Facades\Route;
use Src\Modules\Appointment\Http\AppointmentController;

Route::prefix('appointments')->group(function (): void {
    Route::get('/', [AppointmentController::class, 'index']);
    Route::get('/{id}', [AppointmentController::class, 'show'])->whereNumber('id');
    Route::post('/', [AppointmentController::class, 'store']);
    Route::put('/{id}', [AppointmentController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [AppointmentController::class, 'destroy'])->whereNumber('id');
});

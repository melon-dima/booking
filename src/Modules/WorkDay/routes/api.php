<?php

use Illuminate\Support\Facades\Route;
use Src\Modules\WorkDay\Http\WorkDayController;

Route::prefix('work-days')->group(function (): void {
    Route::get('/', [WorkDayController::class, 'index']);
    Route::get('/{id}', [WorkDayController::class, 'show'])->whereNumber('id');
    Route::post('/', [WorkDayController::class, 'store']);
    Route::put('/{id}', [WorkDayController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [WorkDayController::class, 'destroy'])->whereNumber('id');
});

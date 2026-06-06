<?php

use Illuminate\Support\Facades\Route;
use Src\Modules\Business\Http\BusinessController;

Route::prefix('businesses')->group(function (): void {
    Route::get('/', [BusinessController::class, 'index']);
    Route::get('/{id}', [BusinessController::class, 'show'])->whereNumber('id');
    Route::post('/', [BusinessController::class, 'store']);
    Route::put('/{id}', [BusinessController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [BusinessController::class, 'destroy'])->whereNumber('id');
});

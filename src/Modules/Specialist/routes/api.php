<?php

use Illuminate\Support\Facades\Route;
use Src\Modules\Specialist\Http\SpecialistController;

Route::prefix('specialists')->group(function (): void {
    Route::get('/', [SpecialistController::class, 'index']);
    Route::get('/{id}', [SpecialistController::class, 'show'])->whereNumber('id');
    Route::post('/', [SpecialistController::class, 'store']);
    Route::put('/{id}', [SpecialistController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [SpecialistController::class, 'destroy'])->whereNumber('id');
});

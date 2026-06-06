<?php

use Illuminate\Support\Facades\Route;
use Src\Modules\User\Http\UserController;

Route::prefix('users')->group(function (): void {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/{id}', [UserController::class, 'show'])->whereNumber('id');
    Route::post('/', [UserController::class, 'store']);
    Route::put('/{id}', [UserController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [UserController::class, 'destroy'])->whereNumber('id');
});

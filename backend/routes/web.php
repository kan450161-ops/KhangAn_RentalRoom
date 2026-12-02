<?php

use App\Http\Controllers\Api\Admin\AdminSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('auth/admin')->group(function () {
    Route::post('/login', [AdminSessionController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/logout', [AdminSessionController::class, 'logout'])
        ->middleware(['auth:sanctum', 'admin']);
});

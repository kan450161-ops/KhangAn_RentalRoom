<?php

use App\Http\Controllers\Api\Admin\AdminSessionController;
use App\Http\Controllers\Api\Admin\AmenityController;
use App\Http\Controllers\Api\Admin\AppointmentController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\DepositController;
use App\Http\Controllers\Api\Admin\NotificationController;
use App\Http\Controllers\Api\Admin\RentalRequestController;
use App\Http\Controllers\Api\Admin\ReviewController;
use App\Http\Controllers\Api\Admin\RoomController;
use App\Http\Controllers\Api\Admin\SettingsController;
use App\Http\Controllers\Api\Admin\StatisticsController;
use App\Http\Controllers\Api\Admin\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/admin/session', [AdminSessionController::class, 'session']);

Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/me', [AdminSessionController::class, 'current']);

    // Dashboard & Stats
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/statistics', [StatisticsController::class, 'index']);
    Route::get('/settings', [SettingsController::class, 'index']);
    Route::put('/settings', [SettingsController::class, 'update']);

    // Users
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // Rooms & Approvals
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::post('/rooms', [RoomController::class, 'store']);
    Route::put('/rooms/{id}', [RoomController::class, 'update']);
    Route::delete('/rooms/{id}', [RoomController::class, 'destroy']);
    Route::patch('/rooms/{id}/approve', [RoomController::class, 'approve']);
    Route::patch('/rooms/{id}/reject', [RoomController::class, 'reject']);

    // Amenities
    Route::get('/amenities', [AmenityController::class, 'index']);
    Route::post('/amenities', [AmenityController::class, 'store']);
    Route::put('/amenities/{id}', [AmenityController::class, 'update']);
    Route::delete('/amenities/{id}', [AmenityController::class, 'destroy']);

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::patch('/appointments/{id}/status', [AppointmentController::class, 'updateStatus']);

    // Rental Requests
    Route::get('/rental-requests', [RentalRequestController::class, 'index']);
    Route::patch('/rental-requests/{id}/status', [RentalRequestController::class, 'updateStatus']);

    // Deposits
    Route::get('/deposits', [DepositController::class, 'index']);
    Route::patch('/deposits/{id}/status', [DepositController::class, 'updateStatus']);

    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::patch('/reviews/{id}/status', [ReviewController::class, 'updateStatus']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications', [NotificationController::class, 'store']);
    Route::put('/notifications/{id}', [NotificationController::class, 'update']);
    Route::patch('/notifications/{id}/send', [NotificationController::class, 'send']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
});

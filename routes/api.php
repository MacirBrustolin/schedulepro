<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\WorkingHourController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
        Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:5,1');
        Route::post('reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1');

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('email/verification-notification', [AuthController::class, 'resendVerification'])
                ->middleware('throttle:6,1');
            Route::post('email/verify', [AuthController::class, 'verifyEmail']);
        });
    });

    Route::middleware(['auth:sanctum', 'company', 'throttle:api'])->group(function () {
        Route::get('company', [CompanyController::class, 'show']);
        Route::put('company', [CompanyController::class, 'update']);

        Route::apiResource('employees', EmployeeController::class);
        Route::apiResource('clients', ClientController::class);
        Route::apiResource('services', ServiceController::class);
        Route::apiResource('appointments', AppointmentController::class)->except(['update']);

        Route::post('appointments/{appointment}/confirm', [AppointmentController::class, 'confirm']);
        Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel']);
        Route::post('appointments/{appointment}/complete', [AppointmentController::class, 'complete']);

        Route::get('availability', [AvailabilityController::class, 'index']);
        Route::get('dashboard', [DashboardController::class, 'index']);

        Route::get('employees/{employee}/working-hours', [WorkingHourController::class, 'index']);
        Route::post('employees/{employee}/working-hours', [WorkingHourController::class, 'store']);
        Route::put('employees/{employee}/working-hours/{workingHour}', [WorkingHourController::class, 'update']);
        Route::delete('employees/{employee}/working-hours/{workingHour}', [WorkingHourController::class, 'destroy']);
    });
});

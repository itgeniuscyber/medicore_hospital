<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HospitalDataController;

// Public API Authentication Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes bt wll Require a valid Bearer Token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
//get all users with role admin or doctor or user
    Route::get('/users', [App\Http\Controllers\UserController::class, 'index']);
    // Update a user's role (Only Admins can do this)
    Route::put('/users/{id}/role', [AuthController::class, 'updateRole']);

    // Hospital Data API Routes (Protected by Sanctum)
    Route::get('/patients', [HospitalDataController::class, 'patients']);
    Route::post('/patients', [HospitalDataController::class, 'storePatient']); // New POST route to create a patient
    Route::put('/patients/{id}', [HospitalDataController::class, 'updatePatient']); // New PUT route to edit a patient
    Route::delete('/patients/{id}', [HospitalDataController::class, 'destroyPatient']); // New DELETE route to remove a patient
    
    Route::get('/drugs', [HospitalDataController::class, 'drugs']);
    Route::get('/categories', [HospitalDataController::class, 'categories']);
});

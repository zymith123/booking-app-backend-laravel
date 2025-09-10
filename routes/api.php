<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ping', function () {
    return response()->json(['message' => 'API is working!']);
});

Route::apiResource('services', ServiceController::class);
Route::get('/admin/services-bookings', [ServiceController::class, 'servicesWithBookings']);
Route::apiResource('bookings', BookingController::class);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// Route::middleware(['auth:sanctum', 'is_admin'])->group(function () {
//     Route::get('/users', [UserController::class, 'index']);
// });    
Route::middleware(['auth:sanctum','is_admin'])->get('/users', [UserController::class, 'index']);
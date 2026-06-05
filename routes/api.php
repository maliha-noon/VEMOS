<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\BookingController;

use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\AdminController;

Route::get('/cars', [CarController::class, 'index']);
Route::get('/cars/{id}', [CarController::class, 'show']);
Route::get('/bookings', [BookingController::class, 'index']);
Route::post('/bookings', [BookingController::class, 'store']);
Route::put('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

Route::get('/admin/stats', [AdminController::class, 'getStats']);
Route::get('/admin/bookings', [AdminController::class, 'getAllBookings']);
Route::get('/admin/customers', [AdminController::class, 'getAllCustomers']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('me', [AuthController::class, 'me'])->middleware('jwt.auth');
Route::post('logout', [AuthController::class, 'logout'])->middleware('jwt.auth');
// Route::post('refresh', [AuthController::class, 'refresh'])->middleware('jwt.refresh');
Route::post('refresh', [AuthController::class, 'refresh']);

// 🆕 Get all users (protected)
Route::get('users', [AuthController::class, 'allUsers'])->middleware('jwt.auth');

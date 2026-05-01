<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\DashboardController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/staff', [StaffController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index']);
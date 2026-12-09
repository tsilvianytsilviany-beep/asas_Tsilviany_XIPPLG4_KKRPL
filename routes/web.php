<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AboutController;

// Dashboard
Route::get('/', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index']);

// Data Guru
Route::get('/guru', [GuruController::class, 'index']);

// Tambah, edit, dan hapus hanya untuk admin
Route::middleware('admin')->group(function () {
    Route::get('/guru/create', [GuruController::class, 'create']);
    Route::post('/guru', [GuruController::class, 'store']);
    Route::get('/guru/{id}/edit', [GuruController::class, 'edit']);
    Route::put('/guru/{id}', [GuruController::class, 'update']);
    Route::delete('/guru/{id}', [GuruController::class, 'destroy']);
});

// About
Route::get('/about', [AboutController::class, 'index']);

// Login
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

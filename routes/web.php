<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BoatController;
use App\Http\Controllers\Auth\AuthController;

// Public dashboard
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/data', [AdminController::class, 'dashboardData'])->name('dashboard.data');

    // Custom boat routes (must be before resource routes)
    Route::get('/boats/warnings', [AdminController::class, 'warningsIndex'])->name('boats.warnings');
    Route::get('/boats/dangers', [AdminController::class, 'dangersIndex'])->name('boats.dangers');

    // Resource routes
    Route::resource('boats', BoatController::class);
});

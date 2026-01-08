<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BoatDataController;
use App\Http\Controllers\Api\WeatherController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Boat data endpoints
Route::prefix('boats')->group(function () {
    // Receive data from ESP32
    Route::post('/data', [BoatDataController::class, 'store']);

    // Get all active boats with latest positions
    Route::get('/', [BoatDataController::class, 'index']);

    // Get latest data for a specific boat
    Route::get('/{id}/latest', [BoatDataController::class, 'latest']);

    // Get position history for a specific boat
    Route::get('/{id}/history', [BoatDataController::class, 'history']);
});

// Weather endpoint
Route::get('/weather', [WeatherController::class, 'getWeather']);

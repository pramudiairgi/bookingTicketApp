<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\locationsController;
use App\Http\Controllers\Api\OrdersController;
use App\Http\Controllers\Api\TripsController;
use App\Models\Trips;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);

Route::get('/locations', [LocationsController::class, 'index']);



Route::get('/trips', [TripsController::class, 'index']);





Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrdersController::class, 'index']);
    Route::post('/orders', [OrdersController::class, 'store']);
    Route::post('/locations', [LocationsController::class, 'store']);
});

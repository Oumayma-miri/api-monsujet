<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LogementController;
use App\Http\Controllers\Api\VilleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::apiResource('logements', LogementController::class)->only(['index', 'show']);
Route::apiResource('villes', VilleController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('logements', LogementController::class)->only(['store', 'update', 'destroy']);
});

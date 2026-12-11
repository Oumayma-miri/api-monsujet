<?php

use App\Http\Controllers\Api\LogementController;
use App\Http\Controllers\Api\VilleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('logements', LogementController::class);
Route::apiResource('villes', VilleController::class)->only(['index', 'show']);

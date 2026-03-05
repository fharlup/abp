<?php

use App\Http\Controllers\TempatController;
use App\Models\tempat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('tempat',TempatController::class);
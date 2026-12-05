<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/v1/auth/signup', [AuthController::class, 'signup']);
Route::post('/v1/auth/signin', [AuthController::class, 'signin']);
Route::post('/v1/auth/signout', [AuthController::class, 'signout'])->middleware('auth:sanctum');

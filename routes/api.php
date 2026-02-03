<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;

// REGISTER & LOGIN
Route::post('/register', [AuthController::class, 'register']); // opsional kalau mau register
Route::post('/login', [AuthController::class, 'login']);

// ROUTE YANG PERLU LOGIN
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']); // logout user
    Route::apiResource('posts', PostController::class);        // CRUD posts
});

// GET USER LOGIN
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

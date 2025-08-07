<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::post('signup', [UserController::class, 'signup']);
Route::post('login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [UserController::class, 'logout']);

    Route::apiResource('posts', PostController::class);

});




// Route::post('/signup', [UserController::class, 'signup']);
// Route::post('/login', [UserController::class, 'login']);
// Route::middleware('auth:sanctum')->post('/logout', [UserController::class, 'logout']);
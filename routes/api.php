<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\SignInController;
use App\Http\Controllers\api\ProfileController;

Route::post('/register', [SignInController::class, 'register']);
Route::post('/login', [SignInController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [SignInController::class, 'logout']);

    Route::get('/profile', [ProfileController::class, 'getProfile']);
    Route::put('/profile', [ProfileController::class, 'setProfile']);
    Route::put('/profile/password', [ProfileController::class, 'changePassword']);
    Route::delete('/profile', [ProfileController::class, 'destroyAccount']);
});

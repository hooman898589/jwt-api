<?php
use Illuminate\Support\Facades\Route;


Route::prefix('v1',)->group(function () {
   Route::post('register',[\App\Http\Controllers\Api\AuthController::class, 'register']);
   Route::post('login',[\App\Http\Controllers\Api\AuthController::class, 'login']);

   Route::middleware('auth:api')->group(function () {
        Route::get("profile",[\App\Http\Controllers\Api\AuthController::class, 'profile']);
        Route::post("logout",[\App\Http\Controllers\Api\AuthController::class, 'logout']);
   });
});

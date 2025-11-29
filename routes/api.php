<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\apiController;
use App\Http\Controllers\Api\passwordResetController;

Route::post('register', [apiController::class, 'register']);
Route::post('login', [apiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function(){
Route::get('profile', [apiController::class, 'profile']);
Route::post('logout', [apiController::class, 'logout']);


});

Route::post('forgot-password', [passwordResetController::class, 'sendResetLink']);

Route::post('reset-password', [passwordResetController::class, 'resetPassword']);

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

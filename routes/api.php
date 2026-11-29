<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/auth/register', [ApiController::class, 'register'])->name('api.register');
Route::post('/auth/login', [ApiController::class, 'login'])->name('api.login');


Route::middleware('auth:sanctum')->group(function(){
    Route::post('/auth/logout', [ApiController::class, 'logout'])->name('api.logout');
    Route::get('/me', [ProfileController::class, 'show'])->name('api.me');
    Route::put('/me', [ProfileController::class, 'update'])->name('api.me.update');
    Route::post('/me/avatar', [ProfileController::class, 'updateAvatar'])->name('api.me.avatar.update');
});

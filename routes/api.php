<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

//Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//    return $request->user();
//});

Route::post('/users', [\App\Http\Controllers\UserController::class, 'register']);
Route::post('/users/login', [\App\Http\Controllers\UserController::class, 'login']);
Route::post('/users/refresh', [\App\Http\Controllers\UserController::class, 'refreshToken']);

Route::middleware(\App\Http\Middleware\ApiAuthMiddleware::class)->group(function () {
    Route::get('/users/current', [\App\Http\Controllers\UserController::class, 'get']);
    Route::patch('/users/current', [\App\Http\Controllers\UserController::class, 'update']);
    Route::delete('/users/logout', [\App\Http\Controllers\UserController::class, 'logout']);

    // Layanan Perizinan
    Route::get('/services', [\App\Http\Controllers\ServiceController::class, 'index']);
    Route::get('/services/{id}', [\App\Http\Controllers\ServiceController::class, 'get'])->where('id', '[0-9]+');
    Route::post('/services', [\App\Http\Controllers\ServiceController::class, 'create']);

    // Pengajuan Perizinan
    Route::get('/applications', [\App\Http\Controllers\ApplicationController::class, 'index']);
    Route::get('/applications/{id}', [\App\Http\Controllers\ApplicationController::class, 'get'])->where('id', '[0-9]+');
    Route::post('/applications', [\App\Http\Controllers\ApplicationController::class, 'create']);
    Route::patch('/applications/{id}/review', [\App\Http\Controllers\ApplicationController::class, 'review'])->where('id', '[0-9]+');
});

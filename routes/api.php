<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::get('logout', [AuthController::class, 'logout']);
        Route::get('refresh', [AuthController::class, 'refresh']);
    });
});

Route::middleware([
    'auth:api',
    \App\Http\Middleware\RoleMiddleware::class . ':admin',
])->group(function () {
    Route::apiResource('job-posts', \App\Http\Controllers\API\JobPostController::class);
    Route::get('job-posts/{jobPost}/applicants', [\App\Http\Controllers\API\ApplicantController::class, 'index']);
});
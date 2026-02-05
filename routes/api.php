<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
|--------------------------------------------------------------------------
| API Version 1 Routes
|--------------------------------------------------------------------------
|
| All API v1 routes are prefixed with /api/v1 and served by
| controllers under App\Http\Controllers\Api\V1. Responses include
| an X-API-Version header.
|
*/
Route::prefix('v1')->name('api.v1.')->group(function () {
    // Example user resource routes
    Route::get('/users', [\App\Http\Controllers\Api\V1\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [\App\Http\Controllers\Api\V1\UserController::class, 'show'])->name('users.show');
});

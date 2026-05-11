<?php

use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\CharacterController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('movies', MovieController::class);
    Route::apiResource('characters', CharacterController::class);
    Route::post('characters/{character}/movies', [CharacterController::class, 'attachMovie']);
    Route::delete('characters/{character}/movies/{movieId}', [CharacterController::class, 'detachMovie']);
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\MovieController;

Route::apiResource('characters', CharacterController::class);
Route::apiResource('movies', MovieController::class);

Route::post('/characters/{id}/movies', [CharacterController::class, 'attachMovie']);
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DishController;
use App\Http\Controllers\Api\UserController;

Route::apiResource('platos', DishController::class);

Route::get('users', [UserController::class, 'index']);
Route::put('users/{user}/role', [UserController::class, 'updateRole']);

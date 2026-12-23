<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ExpenseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// prijava, vraca token
Route::post('/login', [AuthController::class, 'login']);

// sve ispod radi samo uz token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('expenses', ExpenseController::class)->names('api.expenses');
});

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\FormController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Agrupar rutas bajo el prefijo v1
Route::prefix('v1')->group(function () {
    // La URL resultante será: /api/v1/users
    Route::get('/users', [FormController::class, 'index']);
    Route::post('/users', [FormController::class, 'store']);
});

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MaterielController;
use App\Http\Controllers\Api\CategorieMaterielController;

// Connexion publique
Route::post('/login', [AuthController::class, 'login']);

// Routes publiques : consultation
Route::apiResource('materiels', MaterielController::class)
    ->only(['index', 'show']);

Route::apiResource('categorie-materiels', CategorieMaterielController::class)
    ->only(['index', 'show']);

// Routes protégées par Sanctum
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('materiels', MaterielController::class)
        ->only(['store', 'update', 'destroy']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

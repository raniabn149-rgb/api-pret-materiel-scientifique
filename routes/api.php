
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MaterielController;
use App\Http\Controllers\Api\CategorieMaterielController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\CaracteristiqueController;

// Connexion publique
Route::post('/login', [AuthController::class, 'login']);

// Inscription publique
Route::post('/register', [RegisterController::class, 'register']);

// Routes publiques : consultation des matériels
Route::apiResource('materiels', MaterielController::class)
    ->only(['index', 'show']);

// Routes publiques : consultation des catégories
Route::apiResource('categorie-materiels', CategorieMaterielController::class)
    ->only(['index', 'show']);

// Routes publiques : consultation des caractéristiques
Route::apiResource('caracteristiques', CaracteristiqueController::class)
    ->only(['index', 'show']);

// Routes protégées par Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);

    // Gestion des matériels
    Route::apiResource('materiels', MaterielController::class)
        ->only(['store', 'update', 'destroy']);

    // Informations de l'utilisateur connecté
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

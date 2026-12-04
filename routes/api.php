
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MaterielController;
use App\Http\Controllers\Api\CategorieMaterielController;

// Route protégée de Sanctum
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Liste et détail des matériels
Route::apiResource('materiels', MaterielController::class)
    ->only(['index', 'show']);

// Liste et détail des catégories
Route::apiResource('categorie-materiels', CategorieMaterielController::class)
    ->only(['index', 'show']);

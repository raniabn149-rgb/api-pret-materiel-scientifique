<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategorieMaterielResource;
use App\Models\CategorieMateriel;

class CategorieMaterielController extends Controller
{
    public function index()
    {
        $categories = CategorieMateriel::withCount('materiels')
            ->latest()
            ->paginate(10);

        return CategorieMaterielResource::collection($categories);
    }

    public function show(string $id)
    {
        $categorie = CategorieMateriel::withCount('materiels')
            ->findOrFail($id);

        return new CategorieMaterielResource($categorie);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategorieMaterielResource;
use App\Models\CategorieMateriel;
use Illuminate\Http\Request;

class CategorieMaterielController extends Controller
{
    public function index(Request $request)
    {
        $query = CategorieMateriel::withCount('materiels');

        // Filtrer par catégorie parente
        if ($request->filled('parent_id')) {
            $query->where('parent_id', $request->query('parent_id'));
        }

        $categories = $query->latest()->paginate(10);

        return CategorieMaterielResource::collection($categories);
    }

    public function show(string $id)
    {
        $categorie = CategorieMateriel::withCount('materiels')
            ->findOrFail($id);

        return new CategorieMaterielResource($categorie);
    }
}

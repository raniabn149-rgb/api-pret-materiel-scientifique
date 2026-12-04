<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MaterielResource;
use App\Models\Materiel;
use Illuminate\Http\Request;

class MaterielController extends Controller
{
    public function index(Request $request)
    {
        $query = Materiel::with([
            'categorieMateriel',
            'caracteristiques',
        ]);

        if ($request->filled('categorie_materiel')) {
            $slug = $request->query('categorie_materiel');

            $query->whereHas('categorieMateriel', function ($q) use ($slug) {
                $q->where('slug', $slug);
            });
        }

        return MaterielResource::collection(
            $query->latest()->paginate(10)
        );
    }

    public function show(string $id)
    {
        $materiel = Materiel::with([
            'categorieMateriel',
            'caracteristiques',
        ])->findOrFail($id);

        return new MaterielResource($materiel);
    }
}

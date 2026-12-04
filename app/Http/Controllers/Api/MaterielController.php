<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterielRequest;
use App\Http\Requests\UpdateMaterielRequest;
use App\Http\Resources\MaterielResource;
use App\Models\Materiel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MaterielController extends Controller
{
   
public function index(Request $request)
{
    $query = Materiel::with([
        'categorieMateriel',
        'caracteristiques',
    ]);

    // Filtre par catégorie
    if ($request->filled('categorie_materiel')) {
        $slug = $request->query('categorie_materiel');

        $query->whereHas('categorieMateriel', function ($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    // Filtre par caractéristique
    if ($request->filled('caracteristique')) {
        $slug = $request->query('caracteristique');

        $query->whereHas('caracteristiques', function ($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    return MaterielResource::collection(
        $query->latest()->paginate(10)
    );
}

    public function store(StoreMaterielRequest $request)
    {
        $data = $request->validated();

        $caracteristiques = $data['caracteristiques'] ?? [];

        unset($data['caracteristiques']);

        $materiel = $request->user()
            ->materiels()
            ->create($data);

        $materiel->caracteristiques()->sync($caracteristiques);

        $materiel->load(['categorieMateriel', 'caracteristiques']);

        return (new MaterielResource($materiel))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $materiel = Materiel::with([
            'categorieMateriel',
            'caracteristiques',
        ])->findOrFail($id);

        return new MaterielResource($materiel);
    }

    public function update(UpdateMaterielRequest $request, Materiel $materiel)
    {
        $data = $request->validated();

        if (array_key_exists('caracteristiques', $data)) {
            $materiel->caracteristiques()->sync($data['caracteristiques']);
            unset($data['caracteristiques']);
        }

        $materiel->update($data);

        $materiel->load(['categorieMateriel', 'caracteristiques']);

        return new MaterielResource($materiel);
    }

    public function destroy(Materiel $materiel)
    {
        Gate::authorize('delete', $materiel);

        $materiel->delete();

        return response()->noContent();
    }
}

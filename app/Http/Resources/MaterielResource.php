<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaterielResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'description' => $this->description,
            'marque' => $this->marque,
            'numero_inventaire' => $this->numero_inventaire,
            'quantite' => $this->quantite,
            'date_acquisition' => $this->date_acquisition?->toIso8601String(),
            'disponible' => $this->disponible,

            'categorie_materiel' => new CategorieMaterielResource(
                $this->whenLoaded('categorieMateriel')
            ),

            'caracteristiques' => CaracteristiqueResource::collection(
                $this->whenLoaded('caracteristiques')
            ),
        ];
    }
}

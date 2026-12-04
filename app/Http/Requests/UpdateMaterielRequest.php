<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterielRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('materiel'));
    }

    public function rules(): array
    {
        $materiel = $this->route('materiel');

        return [
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'marque' => ['nullable', 'string', 'max:255'],
            'numero_inventaire' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('materiels', 'numero_inventaire')->ignore($materiel->id),
            ],
            'quantite' => ['sometimes', 'required', 'integer', 'min:1'],
            'date_acquisition' => ['nullable', 'date'],
            'disponible' => ['sometimes', 'boolean'],
            'categorie_materiel_id' => ['sometimes', 'required', 'exists:categorie_materiels,id'],
            'caracteristiques' => ['sometimes', 'array'],
            'caracteristiques.*' => ['integer', 'exists:caracteristiques,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du matériel est obligatoire.',
            'nom.string' => 'Le nom doit être un texte.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'description.string' => 'La description doit être un texte.',
            'marque.string' => 'La marque doit être un texte.',
            'numero_inventaire.required' => 'Le numéro d’inventaire est obligatoire.',
            'numero_inventaire.unique' => 'Ce numéro d’inventaire existe déjà.',
            'quantite.required' => 'La quantité est obligatoire.',
            'quantite.integer' => 'La quantité doit être un nombre entier.',
            'quantite.min' => 'La quantité doit être au minimum 1.',
            'date_acquisition.date' => 'La date d’acquisition est invalide.',
            'disponible.boolean' => 'La disponibilité doit être vraie ou fausse.',
            'categorie_materiel_id.required' => 'La catégorie est obligatoire.',
            'categorie_materiel_id.exists' => 'La catégorie sélectionnée n’existe pas.',
            'caracteristiques.array' => 'Les caractéristiques doivent être envoyées sous forme de tableau.',
            'caracteristiques.*.integer' => 'Chaque caractéristique doit être un identifiant numérique.',
            'caracteristiques.*.exists' => 'Une caractéristique sélectionnée n’existe pas.',
        ];
    }
}
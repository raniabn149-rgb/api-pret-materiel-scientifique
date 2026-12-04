<?php

namespace Database\Seeders;

use App\Models\Caracteristique;
use Illuminate\Database\Seeder;

class CaracteristiqueSeeder extends Seeder
{
    public function run(): void
    {
        $caracteristiques = [
            'Électrique',
            'Optique',
            'Numérique',
            'Portable',
            'Précision élevée',
            'Résistant',
            'Chimique',
        ];

        foreach ($caracteristiques as $nom) {
            Caracteristique::create([
                'nom' => $nom,
                'description' => 'Caractéristique : ' . $nom,
            ]);
        }
    }
}
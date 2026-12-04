<?php

namespace Database\Seeders;

use App\Models\CategorieMateriel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorieMaterielSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Matériel optique',
            'Matériel de mesure',
            'Matériel de laboratoire',
            'Matériel électrique',
            'Verrerie',
        ];

        foreach ($categories as $nom) {
            CategorieMateriel::create([
                'nom' => $nom,
                'slug' => Str::slug($nom),
                'description' => 'Catégorie de matériel scientifique : ' . $nom,
            ]);
        }
    }
}
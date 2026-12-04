<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategorieMaterielFactory extends Factory
{
    public function definition(): array
    {
        $nom = fake()->unique()->randomElement([
            'Matériel optique',
            'Matériel de mesure',
            'Matériel de laboratoire',
            'Matériel électrique',
            'Verrerie',
            'Matériel informatique',
        ]);

        return [
            'nom' => $nom,
            'slug' => Str::slug($nom),
            'description' => fake()->sentence(),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategorieMaterielFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->randomElement([
                'Matériel optique',
                'Matériel de mesure',
                'Matériel de laboratoire',
                'Matériel électrique',
                'Verrerie',
                'Matériel informatique',
            ]),
            'description' => fake()->sentence(),
        ];
    }
}
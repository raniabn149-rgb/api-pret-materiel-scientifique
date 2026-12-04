<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CaracteristiqueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->randomElement([
                'Électrique',
                'Optique',
                'Numérique',
                'Portable',
                'Précision élevée',
                'Résistant',
                'Chimique',
            ]),
            'description' => fake()->sentence(),
        ];
    }
}
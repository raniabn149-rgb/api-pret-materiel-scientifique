<?php

namespace Database\Factories;

use App\Models\CategorieMateriel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Materiel>
 */
class MaterielFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement([
                'Microscope optique',
                'Balance électronique',
                'Centrifugeuse',
                'pH-mètre',
                'Bécher gradué',
                'Thermomètre numérique',
            ]),
            'description' => fake()->sentence(),
            'marque' => fake()->company(),
            'numero_inventaire' => fake()->unique()->bothify('MAT-####'),
            'quantite' => fake()->numberBetween(1, 10),
            'date_acquisition' => fake()->date(),
            'disponible' => fake()->boolean(80),
            'user_id' => User::factory(),
            'categorie_materiel_id' => CategorieMateriel::inRandomOrder()->value('id'),
        ];
    }

    public function disponible(): static
    {
        return $this->state(fn (array $attributes) => [
            'disponible' => true,
        ]);
    }
}
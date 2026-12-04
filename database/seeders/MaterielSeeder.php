<?php

namespace Database\Seeders;

use App\Models\CategorieMateriel;
use App\Models\Caracteristique;
use App\Models\Materiel;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaterielSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $categories = CategorieMateriel::all();
        $caracteristiques = Caracteristique::all();

        Materiel::factory(20)->create([
            'user_id' => $user->id,
        ])->each(function ($materiel) use ($caracteristiques) {
            $materiel->caracteristiques()->attach(
                $caracteristiques->random(rand(1, 3))->pluck('id')->toArray()
            );
        });
    }
}
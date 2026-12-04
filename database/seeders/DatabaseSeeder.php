<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer deux utilisateurs
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Technicien',
            'email' => 'technicien@example.com',
            'password' => Hash::make('password123'),
        ]);

        // 2. Créer les catégories
        $this->call(CategorieMaterielSeeder::class);

        // 3. Créer les caractéristiques
        $this->call(CaracteristiqueSeeder::class);

        // 4. Créer les matériels
        $this->call(MaterielSeeder::class);
    }
}
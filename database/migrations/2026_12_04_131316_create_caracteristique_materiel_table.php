<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('caracteristique_materiel', function (Blueprint $table) {
            $table->id();

            $table->foreignId('caracteristique_id')
                  ->constrained('caracteristiques')
                  ->cascadeOnDelete();

            $table->foreignId('materiel_id')
                  ->constrained('materiels')
                  ->cascadeOnDelete();

            $table->unique(['caracteristique_id', 'materiel_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caracteristique_materiel');
    }
};
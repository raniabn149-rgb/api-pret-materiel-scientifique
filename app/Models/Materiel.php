<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Materiel extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'marque',
        'numero_inventaire',
        'quantite',
        'date_acquisition',
        'disponible',
        'user_id',
        'categorie_materiel_id',
    ];

    protected function casts(): array
    {
        return [
            'date_acquisition' => 'date',
            'disponible' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categorieMateriel(): BelongsTo
    {
        return $this->belongsTo(CategorieMateriel::class);
    }

    public function caracteristiques(): BelongsToMany
    {
        return $this->belongsToMany(Caracteristique::class)
                    ->withTimestamps();
    }
}
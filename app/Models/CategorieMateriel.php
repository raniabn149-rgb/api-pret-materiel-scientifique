<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategorieMateriel extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'parent_id',
    ];

    public function materiels(): HasMany
    {
        return $this->hasMany(Materiel::class);
    }

    // Catégorie parente
    public function parent()
    {
        return $this->belongsTo(CategorieMateriel::class, 'parent_id');
    }

    // Sous-catégories
    public function enfants(): HasMany
    {
        return $this->hasMany(CategorieMateriel::class, 'parent_id');
    }
}

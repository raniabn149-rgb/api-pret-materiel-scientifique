<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Caracteristique extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
    ];

    public function materiels(): BelongsToMany
    {
        return $this->belongsToMany(Materiel::class)
                    ->withTimestamps();
    }
}
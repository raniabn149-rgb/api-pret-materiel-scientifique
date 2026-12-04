<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CaracteristiqueResource;
use App\Models\Caracteristique;

class CaracteristiqueController extends Controller
{
    public function index()
    {
        return CaracteristiqueResource::collection(
            Caracteristique::all()
        );
    }

    public function show(Caracteristique $caracteristique)
    {
        return new CaracteristiqueResource($caracteristique);
    }
}

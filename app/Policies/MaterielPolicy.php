<?php

namespace App\Policies;

use App\Models\Materiel;
use App\Models\User;

class MaterielPolicy
{
    public function update(User $user, Materiel $materiel): bool
    {
        return $user->id === $materiel->user_id;
    }

    public function delete(User $user, Materiel $materiel): bool
    {
        return $user->id === $materiel->user_id;
    }
}
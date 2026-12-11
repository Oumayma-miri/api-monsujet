<?php

namespace App\Policies;

use App\Models\Logement;
use App\Models\User;

class LogementPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Logement $logement): bool
    {
        return $user->id === $logement->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Logement $logement): bool
    {
        return $user->id === $logement->user_id;
    }
}

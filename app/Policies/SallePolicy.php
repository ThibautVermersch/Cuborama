<?php

namespace App\Policies;

use App\Models\Salle;
use App\Models\User;
use App\Role;

class SallePolicy
{
    public function create(User $user): bool
    {
        return in_array($user->role, [Role::ADMIN, Role::COMMISSAIRE], true);
    }

    public function update(User $user, Salle $salle): bool
    {
        return $this->peutGerer($user, $salle);
    }

    public function delete(User $user, Salle $salle): bool
    {
        return $this->peutGerer($user, $salle);
    }

    public function gererParcours(User $user, Salle $salle): bool
    {
        return $this->peutGerer($user, $salle);
    }

    private function peutGerer(User $user, Salle $salle): bool
    {
        if ($user->role === Role::ADMIN) {
            return true;
        }

        // (int) : null devient 0, qui n'est jamais un id d'utilisateur
        return $user->role === Role::COMMISSAIRE
            && (int) $salle->commissaire_id === $user->id;
    }
}
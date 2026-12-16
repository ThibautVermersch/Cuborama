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

    private function peutGerer(User $user, Salle $salle): bool
    {
        if ($user->role === Role::ADMIN) {
            return true;
        }

        if ($user->role !== Role::COMMISSAIRE) {
            return false;
        }

        $salle = $salle->salle;
        if ($salle === null) {
            return false;
        }

        // (int) : selon la base, l'id peut arriver en texte ; null devient 0, qui n'est jamais un id.
        return $salle->editable && (int) $salle->user_id === $user->id;
    }
}
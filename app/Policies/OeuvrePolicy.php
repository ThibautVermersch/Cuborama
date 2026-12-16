<?php

namespace App\Policies;

use App\Models\User;
use App\Role;

/**
 * Règles d'accès aux oeuvres.
 * Laravel trouve cette classe tout seul : OeuvrePolicy <-> modèle Oeuvre.
 */
class OeuvrePolicy
{
    /**
     * Qui peut créer une oeuvre ? L'admin et les commissaires.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [Role::ADMIN, Role::COMMISSAIRE], true);
    }
}
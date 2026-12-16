<?php

namespace App\Policies;

use App\Models\Oeuvre;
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

    /**
     * Qui peut supprimer CETTE oeuvre ?
     */
    public function delete(User $user, Oeuvre $oeuvre): bool
    {
        // L'admin peut toujours
        if ($user->role === Role::ADMIN) {
            return true;
        }

        // À part l'admin, seul un commissaire peut éventuellement supprimer
        if ($user->role !== Role::COMMISSAIRE) {
            return false;
        }

        // Oeuvre non exposée : réservée à l'admin
        $salle = $oeuvre->salle;
        if ($salle === null) {
            return false;
        }

        // Le commissaire doit être propriétaire de la salle ET la salle doit être modifiable.
        // (int) : selon la base, l'id peut arriver en texte ; null devient 0, qui n'est jamais un id.
        return $salle->editable && (int) $salle->user_id === $user->id;
    }
}
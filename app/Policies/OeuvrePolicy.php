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
     * Qui peut modifier CETTE oeuvre ? (mêmes règles que la suppression)
     */
    public function update(User $user, Oeuvre $oeuvre): bool
    {
        return $this->peutGerer($user, $oeuvre);
    }

    /**
     * Qui peut supprimer CETTE oeuvre ?
     */
    public function delete(User $user, Oeuvre $oeuvre): bool
    {
        return $this->peutGerer($user, $oeuvre);
    }

    /**
     * Règle commune à la modification et à la suppression :
     *  - l'admin peut toujours ;
     *  - un commissaire seulement si l'oeuvre est dans SA salle et que la salle est editable ;
     *  - une oeuvre sans salle est réservée à l'admin.
     */
    private function peutGerer(User $user, Oeuvre $oeuvre): bool
    {
        if ($user->role === Role::ADMIN) {
            return true;
        }

        if ($user->role !== Role::COMMISSAIRE) {
            return false;
        }

        $salle = $oeuvre->salle;
        if ($salle === null) {
            return false;
        }

        // (int) : selon la base, l'id peut arriver en texte ; null devient 0, qui n'est jamais un id.
        return $salle->editable && (int) $salle->user_id === $user->id;
    }
}
<?php

namespace App\Policies;

use App\Models\Oeuvre;
use App\Models\Salle;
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
     * Exposer CETTE oeuvre dans CETTE salle :
     *  - l'oeuvre ne doit être exposée nulle part (une seule salle à la fois) ;
     *  - l'utilisateur doit pouvoir gérer la salle de destination.
     * Appel : Gate::authorize('exposer', [$oeuvre, $salle])
     */
    public function exposer(User $user, Oeuvre $oeuvre, Salle $salle): bool
    {
        if ($oeuvre->salle_id !== null) {
            return false;
        }

        return $this->peutGererSalle($user, $salle);
    }

    /**
     * Retirer CETTE oeuvre de sa salle :
     *  - l'oeuvre doit être exposée ;
     *  - l'utilisateur doit pouvoir gérer la salle où elle se trouve.
     */
    public function retirer(User $user, Oeuvre $oeuvre): bool
    {
        $salle = $oeuvre->salle;
        if ($salle === null) {
            return false;
        }

        return $this->peutGererSalle($user, $salle);
    }

    /**
     * Règle commune à la modification et à la suppression d'une oeuvre :
     *  - une oeuvre sans salle est réservée à l'admin ;
     *  - sinon, il faut pouvoir gérer sa salle.
     */
    private function peutGerer(User $user, Oeuvre $oeuvre): bool
    {
        if ($user->role === Role::ADMIN) {
            return true;
        }

        $salle = $oeuvre->salle;
        if ($salle === null) {
            return false;
        }

        return $this->peutGererSalle($user, $salle);
    }

    /**
     * Qui peut gérer le contenu d'une salle ?
     *  - l'admin, toujours ;
     *  - un commissaire, seulement si c'est SA salle et qu'elle est editable.
     */
    private function peutGererSalle(User $user, Salle $salle): bool
    {
        if ($user->role === Role::ADMIN) {
            return true;
        }

        if ($user->role !== Role::COMMISSAIRE) {
            return false;
        }

        // (int) : selon la base, l'id peut arriver en texte ; null devient 0, qui n'est jamais un id.
        return $salle->editable && (int) $salle->user_id === $user->id;
    }
}
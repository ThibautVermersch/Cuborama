<?php

namespace App\Policies;

use App\Models\Commentaire;
use App\Models\Oeuvre;
use App\Models\User;
use App\Role;

/**
 * Règles d'accès aux commentaires.
 * Laravel trouve cette classe tout seul : CommentairePolicy <-> modèle Commentaire.
 */
class CommentairePolicy
{
    /**
     * Un utilisateur connecté peut commenter une oeuvre... une seule fois.
     * Le 2e paramètre ($oeuvre) est passé avec : Gate::authorize('create', [Commentaire::class, $oeuvre])
     */
    public function create(User $user, Oeuvre $oeuvre): bool
    {
        $dejaCommente = $oeuvre->commentaires()
            ->where('user_id', $user->id)
            ->exists();

        return ! $dejaCommente;
    }

    /**
     * Modifier : l'auteur du commentaire, ou l'admin.
     */
    public function update(User $user, Commentaire $commentaire): bool
    {
        return $this->estAuteurOuAdmin($user, $commentaire);
    }

    /**
     * Supprimer : l'auteur du commentaire, ou l'admin.
     */
    public function delete(User $user, Commentaire $commentaire): bool
    {
        return $this->estAuteurOuAdmin($user, $commentaire);
    }

    private function estAuteurOuAdmin(User $user, Commentaire $commentaire): bool
    {
        return $user->role === Role::ADMIN
            || (int) $commentaire->user_id === $user->id;
    }
}
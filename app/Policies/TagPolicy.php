<?php

namespace App\Policies;

use App\Models\Tag;
use App\Models\User;
use App\Role;

/**
 * Règles d'accès aux tags : tout est réservé à l'admin.
 * Laravel trouve cette classe tout seul : TagPolicy <-> modèle Tag.
 */
class TagPolicy
{
    /**
     * Voir la page d'administration des tags.
     */
    public function viewAny(User $user): bool
    {
        return $this->estAdmin($user);
    }

    public function create(User $user): bool
    {
        return $this->estAdmin($user);
    }

    public function update(User $user, Tag $tag): bool
    {
        return $this->estAdmin($user);
    }

    public function delete(User $user, Tag $tag): bool
    {
        return $this->estAdmin($user);
    }

    private function estAdmin(User $user): bool
    {
        return $user->role === Role::ADMIN;
    }
}
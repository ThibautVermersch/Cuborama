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
}
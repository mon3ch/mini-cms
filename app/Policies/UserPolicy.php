<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function changeRole(User $user, User $target): bool
    {
        return $user->isAdmin() && $user->id !== $target->id;
    }
}

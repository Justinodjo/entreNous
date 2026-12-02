<?php

namespace App\Policies;

use App\Models\Dinner;
use App\Models\User;

class DinnerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Dinner $dinner): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Dinner $dinner): bool
    {
        return $user->is_active;
    }

    /** Seul un administrateur peut supprimer définitivement un dîner (les gestionnaires peuvent l'archiver). */
    public function delete(User $user, Dinner $dinner): bool
    {
        return $user->isAdmin();
    }
}

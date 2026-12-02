<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Reservation $reservation): bool
    {
        return $user->is_active;
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->isAdmin();
    }
}

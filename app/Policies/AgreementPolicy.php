<?php

namespace App\Policies;

use App\Models\Agreement;
use App\Models\User;

class AgreementPolicy
{
    public function view(User $user, Agreement $agreement): bool
    {
        return $user->isAdmin()
            || $agreement->organizer_id === $user->id
            || $agreement->sponsor_id === $user->id;
    }

    public function update(User $user, Agreement $agreement): bool
    {
        return $user->isAdmin() || $agreement->organizer_id === $user->id;
    }

    public function sign(User $user, Agreement $agreement): bool
    {
        return $agreement->sponsor_id === $user->id || $agreement->organizer_id === $user->id;
    }

    public function updateRealization(User $user, Agreement $agreement): bool
    {
        return $user->isAdmin() || $agreement->organizer_id === $user->id;
    }
}

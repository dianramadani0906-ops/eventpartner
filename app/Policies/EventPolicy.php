<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isOrganizer();
    }

    public function view(User $user, Event $event): bool
    {
        return $user->isAdmin() || $event->organizer_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isOrganizer();
    }

    public function update(User $user, Event $event): bool
    {
        return $user->isAdmin() || $event->organizer_id === $user->id;
    }

    public function delete(User $user, Event $event): bool
    {
        if (! $user->isAdmin() && $event->organizer_id !== $user->id) {
            return false;
        }

        // Prevent deletion if active agreements exist
        return ! $event->agreements()->whereNotIn('status', ['cancelled'])->exists();
    }
}

<?php

namespace App\Policies;

use App\Models\Negotiation;
use App\Models\User;

class NegotiationPolicy
{
    public function view(User $user, Negotiation $negotiation): bool
    {
        $submission = $negotiation->submission;

        return $user->isAdmin()
            || $submission->sponsor_id === $user->id
            || $submission->event->organizer_id === $user->id;
    }

    public function sendMessage(User $user, Negotiation $negotiation): bool
    {
        if ($negotiation->status === 'cancelled' || $negotiation->status === 'closed') {
            return false;
        }

        $submission = $negotiation->submission;

        return $submission->sponsor_id === $user->id
            || $submission->event->organizer_id === $user->id;
    }
}

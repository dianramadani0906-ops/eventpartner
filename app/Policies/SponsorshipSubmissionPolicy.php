<?php

namespace App\Policies;

use App\Models\SponsorshipSubmission;
use App\Models\User;

class SponsorshipSubmissionPolicy
{
    public function view(User $user, SponsorshipSubmission $submission): bool
    {
        return $user->isAdmin()
            || $submission->sponsor_id === $user->id
            || $submission->event->organizer_id === $user->id;
    }

    public function review(User $user, SponsorshipSubmission $submission): bool
    {
        return $user->isAdmin() || $submission->event->organizer_id === $user->id;
    }

    public function cancel(User $user, SponsorshipSubmission $submission): bool
    {
        return $submission->sponsor_id === $user->id
            && in_array($submission->status, ['submitted', 'under_review'], true);
    }
}

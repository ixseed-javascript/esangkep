<?php

namespace App\Policies;

use App\Models\Meeting;
use App\Models\User;

class MeetingPolicy
{
    public function view(User $user, Meeting $meeting): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $meeting->visibility === Meeting::VISIBILITY_PUBLISHED;
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}

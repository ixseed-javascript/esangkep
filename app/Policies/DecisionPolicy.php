<?php

namespace App\Policies;

use App\Models\Decision;
use App\Models\User;

class DecisionPolicy
{
    public function view(User $user, Decision $decision): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $decision->visibility === Decision::VISIBILITY_PUBLISHED;
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}

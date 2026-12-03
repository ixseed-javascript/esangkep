<?php

namespace App\Policies;

use App\Models\ActionItem;
use App\Models\Decision;
use App\Models\User;

class ActionItemPolicy
{
    public function view(User $user, ActionItem $actionItem): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($actionItem->assigned_to === $user->id) {
            return true;
        }

        return $actionItem->decision && $actionItem->decision->visibility === Decision::VISIBILITY_PUBLISHED;
    }

    public function updateProgress(User $user, ActionItem $actionItem): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $actionItem->assigned_to === $user->id;
    }
}

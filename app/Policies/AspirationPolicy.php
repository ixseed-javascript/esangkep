<?php

namespace App\Policies;

use App\Models\Aspiration;
use App\Models\User;

class AspirationPolicy
{
    public function view(User $user, Aspiration $aspiration): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($aspiration->user_id === $user->id) {
            return true;
        }

        return $aspiration->visibility === Aspiration::VISIBILITY_PUBLIC
            && in_array($aspiration->status, [
                Aspiration::STATUS_ACCEPTED,
                Aspiration::STATUS_SCHEDULED,
                Aspiration::STATUS_COMPLETED,
            ], true);
    }

    public function update(User $user, Aspiration $aspiration): bool
    {
        return $aspiration->user_id === $user->id && $aspiration->isEditableByOwner();
    }

    public function delete(User $user, Aspiration $aspiration): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $aspiration->user_id === $user->id && $aspiration->isEditableByOwner();
    }
}

<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\User;

class ProfilePolicy
{
    public function report(User $user, Profile $profile): bool
    {
        if ((int) $profile->user_id === (int) $user->id) {
            return false;
        }

        $owner = $profile->user;

        if ($owner && ($owner->is_admin || $owner->hasRole(UserRole::ADMIN->value))) {
            return false;
        }

        return true;
    }
}

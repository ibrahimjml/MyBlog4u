<?php

namespace App\Policies;

use App\Models\BookmarkList;
use App\Models\User;

class BookmarkListPolicy
{
    public function before(User $user, string $ability, mixed $model = null): bool|null
    {
        if ($user->hasRole(\App\Enums\UserRole::ADMIN->value)) {
            return true;
        }

        if ($model instanceof BookmarkList && $model->user?->hasRole(\App\Enums\UserRole::ADMIN->value)) {
            return in_array($ability, ['update', 'delete', 'report'], true)
               ? false
               : null;
        }

        return null;
    }
    public function view(?User $user, BookmarkList $list): bool
    {
        if ($list->is_public) {
            return true;
        }

        return $list->isOwnedBy($user);
    }

    public function update(User $user, BookmarkList $list): bool
    {
        return $list->isOwnedBy($user);
    }

    public function delete(User $user, BookmarkList $list): bool
    {
        return $list->isOwnedBy($user) && ! $list->isDefault();
    }

    public function report(User $user, BookmarkList $list): bool
    {
        return $list->is_public && ! $list->isOwnedBy($user);
    }
}

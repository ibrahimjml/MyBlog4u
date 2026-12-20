<?php

namespace App\Queries;

use App\Models\User;

class AuthFollowingQuery
{
	  private static array $followingStatuses = [];
	 /**
     * Return the authenticated user's follow statuses keyed by user id.
     *
     * @param  \App\Models\User|null  $user
     * @return array<int, mixed>
     */
    public static function getFollowingStatuses(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        return self::$followingStatuses[$user->getKey()] ??= $user
            ->allFollowings()
            ->select('users.id', 'followers.status')
            ->pluck('followers.status', 'users.id')
            ->toArray();
    }
}
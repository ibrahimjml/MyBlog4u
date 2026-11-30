<?php

namespace App\Enums;

enum FollowingTab: string
{
    case FOLLOWING = 'following';
    case FOLLOWERS = 'followers';

    public function label(): string
    {
        return match ($this) {
            self::FOLLOWING => 'Following',
            self::FOLLOWERS => 'Followers',
        };
    }

    public function relation(): string
    {
        return match ($this) {
            self::FOLLOWING => 'followings',
            self::FOLLOWERS => 'followers',
        };
    }

    public function emptyMessage(): string
    {
        return match ($this) {
            self::FOLLOWING => 'This account is not following anyone yet.',
            self::FOLLOWERS => 'No one is following this account yet.',
        };
    }
}

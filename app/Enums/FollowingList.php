<?php

namespace App\Enums;

enum FollowingList: string
{
    case EVERYONE = 'everyone';
    case HIDDEN   = 'hidden';

    public function label(): string
    {
        return match ($this) {
            self::EVERYONE => 'Everyone',
            self::HIDDEN   => 'Only you',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::EVERYONE => 'Anyone can see the people you follow.',
            self::HIDDEN   => 'Only you can see the people you follow.',
        };
    }

    public static function default(): self
    {
        return self::EVERYONE;
    }

    public function isHidden(): bool
    {
        return $this === self::HIDDEN;
    }
}

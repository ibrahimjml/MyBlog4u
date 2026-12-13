<?php

namespace App\Enums\BookmarkList;

enum LibraryTab: string
{
    case OWNED = 'lists';
    case SAVED = 'saved';

    public function label(): string
    {
        return match ($this) {
            self::OWNED => 'Your Lists',
            self::SAVED => 'Saved Lists',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::OWNED => 'fas fa-bookmark',
            self::SAVED => 'far fa-bookmark',
        };
    }

    public static function default(): self
    {
        return self::OWNED;
    }
}

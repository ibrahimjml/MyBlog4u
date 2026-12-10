<?php

namespace App\Enums\BookmarkList;

enum DefaultBookmarkList: string
{
    case READING_LIST = 'reading-list';

    public function name(): string
    {
        return match ($this) {
            self::READING_LIST => 'Reading list',
        };
    }

    public function slug(): string
    {
        return $this->value;
    }

    public static function default(): self
    {
        return self::READING_LIST;
    }
}

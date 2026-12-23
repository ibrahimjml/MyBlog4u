<?php

namespace App\Enums\Dashboard;

enum PostOverviewSort: string
{
    case RECENT = 'recent';
    case MOST_LIKED = 'most-liked';
    case MOST_COMMENTED = 'most-commented';
    case MOST_VIEWED = 'most-viewed';

    public function label(): string
    {
        return match ($this) {
            self::RECENT         => 'Recently Created',
            self::MOST_LIKED     => 'Most Liked',
            self::MOST_COMMENTED => 'Most Commented',
            self::MOST_VIEWED    => 'Most Viewed',
        };
    }
}

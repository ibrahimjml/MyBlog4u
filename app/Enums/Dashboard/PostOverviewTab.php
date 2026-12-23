<?php

namespace App\Enums\Dashboard;

use App\Enums\PostStatus;

enum PostOverviewTab: string
{
    case ALL = 'all';
    case PUBLISHED = 'published';
    case DRAFTS = 'drafts';
    case SCHEDULED = 'scheduled';
    case PENDING = 'pending';

    public function label(): string
    {
        return match ($this) {
            self::ALL       => 'All',
            self::PUBLISHED => 'Published',
            self::DRAFTS    => 'Drafts',
            self::SCHEDULED => 'Scheduled',
            self::PENDING => 'Pending',
        };
    }

    public function status(): ?PostStatus
    {
        return match ($this) {
            self::ALL       => null,
            self::PUBLISHED => PostStatus::PUBLISHED,
            self::DRAFTS    => PostStatus::DRAFT,
            self::SCHEDULED => PostStatus::SCHEDULED,
            self::PENDING => PostStatus::PENDING,
        };
    }
}

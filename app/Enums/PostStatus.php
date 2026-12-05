<?php

namespace App\Enums;

enum PostStatus:string
{
    case PENDING   = 'pending';
    case DRAFT     = 'draft';
    case SCHEDULED = 'scheduled';
    case PUBLISHED = 'published';
    case BANNED    = 'banned';

    public function label(): string
    {
        return match ($this) {
            self::PENDING   => 'Pending',
            self::DRAFT     => 'Draft',
            self::SCHEDULED => 'Scheduled',
            self::PUBLISHED => 'Published',
            self::BANNED    => 'Banned',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING   => 'bg-yellow-500',
            self::DRAFT     => 'bg-blue-500',
            self::SCHEDULED => 'bg-violet-500',
            self::PUBLISHED => 'bg-green-500',
            self::BANNED    => 'bg-red-500',
        };
    }

    public function canToggle(): bool
    {
        return $this->toggleIntent() !== null;
    }

    public function toggleIntent(): ?self
    {
        return match ($this) {
            self::DRAFT     => self::PUBLISHED,
            self::SCHEDULED => self::PUBLISHED,
            self::PUBLISHED => self::DRAFT,
            self::PENDING   => self::DRAFT,
            self::BANNED    => null,
        };
    }

    public function toggleLabel(): ?string
    {
        return match ($this) {
            self::DRAFT     => 'Publish',
            self::SCHEDULED => 'Un schedule',
            self::PUBLISHED => 'Un publish',
            self::PENDING   => 'Move to draft',
            self::BANNED    => null,
        };
    }

    public function toggleIcon(): ?string
    {
        return match ($this) {
            self::DRAFT     => 'fa-upload',
            self::SCHEDULED => 'fa-clock',
            self::PUBLISHED => 'fa-eye-slash',
            self::PENDING   => 'fa-rotate-left',
            self::BANNED    => null,
        };
    }
    public static function forMyDashboard()
    {
        return [
            self::PENDING,
            self::DRAFT,
            self::SCHEDULED,
            self::PUBLISHED,
        ];
    }
    public static function forUserCreation()
    {
        return [
            self::PUBLISHED->value => 'publish (public)',
            self::DRAFT->value     => 'save as draft (private)',
            self::SCHEDULED->value => 'schedule for later (private)',
        ];
    }
}

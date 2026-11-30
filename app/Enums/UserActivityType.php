<?php

namespace App\Enums;

enum UserActivityType: string
{
     case Posted    = 'Posted';
     case Commented = 'Commented';
     case Replied   = 'Replied';
     case Mentioned = 'Mentioned';
     case Followed  = 'Followed';
     case Liked     = 'Liked';

    public function label(): string
    {
        return match ($this) {
            self::Posted      => 'Published an article',
            self::Commented   => 'Commented on an article',
            self::Replied     => 'Replied to a comment',
            self::Mentioned   => 'Mentioned someone',
            self::Followed    => 'Started following',
            self::Liked       => 'Liked an article',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Posted      => 'fas fa-pen',
            self::Commented   => 'far fa-comment-dots',
            self::Replied     => 'fas fa-reply',
            self::Mentioned   => 'fas fa-at',
            self::Followed    => 'fas fa-user-plus',
            self::Liked       => 'fas fa-heart',
        };
    }

    public function accent(): string
    {
        return match ($this) {
            self::Posted      => 'text-primary',
            self::Commented   => 'text-muted-foreground',
            self::Replied     => 'text-muted-foreground',
            self::Mentioned   => 'text-muted-foreground',
            self::Followed    => 'text-muted-foreground',
            self::Liked       => 'text-muted-foreground',
        };
    }

    public function isComment(): bool
    {
        return $this === self::Commented || $this === self::Replied;
    }

    public function isMention(): bool
    {
        return $this === self::Mentioned;
    }

    public function anchor(?string $commentUuid = null): string
    {
        return ($this->isComment() || $this->isMention()) && filled($commentUuid)
            ? "#comment-{$commentUuid}"
            : '';
    }
}

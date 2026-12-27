<?php

namespace App\Enums;

enum NotificationType:string
{
    case LIKE = 'like';
    case POSTCREATED = 'Postcreated';
    case POSTAPPROVED = 'postapproved';
    case COMMENTS = 'comments';
    case REPORT = 'postreport';
    case FOLLOW = 'follow';
    case FOLLOWACCEPT = 'followaccept';
    case VIEWEDPROFILE = 'viewedprofile';
    case MENTION = 'mention';
    case NEWUSER = 'newuser';

    public function label()
    {
      return match ($this) {
        self::LIKE          => 'Likes',
        self::POSTCREATED   => 'Post Created',
        self::POSTAPPROVED  => 'Post Approved',
        self::COMMENTS      => 'Comments',
        self::REPORT        => 'Reports',
        self::FOLLOW        => 'Follows',
        self::FOLLOWACCEPT  => 'Follow Accept',
        self::VIEWEDPROFILE => 'Viewed Profiles',
        self::MENTION       => 'Mentions',
        self::NEWUSER       => 'New Registered Users',
      };
    }
    public function description()
    {
      return match ($this) {
        self::LIKE          => 'get notified when someone likes on post.',
        self::POSTCREATED   => 'get notified when someone posted new.',
        self::POSTAPPROVED  => 'get notified when your post has been approved.',
        self::COMMENTS      => 'get notified when someone commented or replied on post.',
        self::REPORT        => 'get notified when report has been made in post, profile, comment or list.',
        self::FOLLOW        => 'get notified when someone requested to follow.',
        self::FOLLOWACCEPT  => 'get notified when someone accept follows requests.',
        self::VIEWEDPROFILE => 'get notified when someone viewed user profile.',
        self::MENTION       => 'get notified when a someone mentioned any user.',
        self::NEWUSER       => 'get notified when a new user join platform.',
      };
    }
    public static function filterOptions(): array
    {
        $types = array_merge(
            self::postRelated(),
            self::userRelated(),
            self::system()
        );

        return array_merge(
            [['value' => 'all', 'label' => 'All']],
            array_map(
                fn (self $type): array => ['value' => $type->value, 'label' => $type->label()],
                $types
            )
        );
    }

    public function icon(): string
    {
      return match ($this) {
        self::LIKE          => 'fas fa-heart',
        self::POSTCREATED   => 'fas fa-pen',
        self::POSTAPPROVED  => 'fas fa-check-circle',
        self::COMMENTS      => 'fas fa-comment',
        self::REPORT        => 'fas fa-flag',
        self::FOLLOW        => 'fas fa-user-plus',
        self::FOLLOWACCEPT  => 'fas fa-user-check',
        self::VIEWEDPROFILE => 'fas fa-eye',
        self::MENTION       => 'fas fa-at',
        self::NEWUSER       => 'fas fa-user',
      };
    }

    public static function postRelated(): array
    {
        return [
            self::LIKE,
            self::POSTCREATED,
            self::COMMENTS,
            self::MENTION,
        ];
    }

    public static function userRelated(): array
    {
        return [
            self::FOLLOW,
            self::FOLLOWACCEPT,
            self::VIEWEDPROFILE,
        ];
    }

    public static function system(): array
    {
        return [
            self::POSTAPPROVED,
            self::REPORT,
        ];
    }
}

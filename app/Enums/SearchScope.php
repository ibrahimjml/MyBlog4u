<?php

namespace App\Enums;

use App\Models\Category;
use App\Models\Hashtag;
use App\Models\Post;
use App\Models\Scraping\ScrapedPost;
use App\Models\User;

enum SearchScope: string
{
    case All = 'all';
    case Post = 'posts';
    case User = 'users';
    case Hashtag = 'tags';
    case Category = 'categories';
    case News = 'news';

    public function modelClass(): ?string
    {
        return match ($this) {
            self::All => null,
            self::Post => Post::class,
            self::User => User::class,
            self::Hashtag => Hashtag::class,
            self::Category => Category::class,
            self::News => ScrapedPost::class,
        };
    }

    /**
     * Concrete model scopes (excludes the global "all" scope).
     *
     * @return array<int, self>
     */
    public static function models(): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $scope): bool => $scope !== self::All,
        ));
    }

    public function toSearchType(): SearchType
    {
        return SearchType::from($this->value);
    }

    public static function fromSearchType(SearchType $type): self
    {
        return self::from($type->value);
    }
}

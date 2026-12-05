<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class BentoQuota
{
    public static function available(): int
    {
        return max(0, self::limit() - self::used());
    }

    public static function used(): int
    {
        return (int) Cache::get(self::key(), 0);
    }

    public static function increment(int $count = 1): void
    {
        if ($count <= 0) {
            return;
        }

        $key = self::key();

        Cache::add($key, 0, now()->endOfMonth());
        Cache::increment($key, $count);
    }

    private static function limit(): int
    {
        return (int) config('posts.notifications.bento_monthly_limit', 300);
    }

    private static function key(): string
    {
        return 'bento:quota:'.now()->format('Y-m');
    }
}

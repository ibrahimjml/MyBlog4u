<?php

namespace App\Services;

use App\Enums\SearchScope;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Redis;

class SearchRecentStore
{
    private const LIMIT = 10;

    private const KEY_PREFIX = 'search:recent:';

    /**
     * Store a query at the head of the user's capped recent list.
     */
    public function push(int $userId, SearchScope $scope, string $query): void
    {
        $key = $this->key($userId);

        Redis::connection()->lpush($key, $this->encode($scope, $query));
        Redis::connection()->ltrim($key, 0, self::LIMIT - 1);
    }

    /**
     * Read the latest queries for a user, optionally filtered by scope.
     */
    public function recent(int $userId, ?SearchScope $scope, int $limit): Collection
    {
        return collect(Redis::connection()->lrange($this->key($userId), 0, self::LIMIT - 1))
            ->map(fn (string $payload): ?array => json_decode($payload, true))
            ->filter(fn ($entry): bool => is_array($entry) && isset($entry['query']))
            ->when($scope && $scope !== SearchScope::All, fn (Collection $entries): Collection => $entries
                ->where('scope', $scope->value))
            ->pluck('query')
            ->unique()
            ->take($limit)
            ->values();
    }

    /**
     * Remove all recent queries for a user, or only those within one scope.
     */
    public function clear(int $userId, ?SearchScope $scope = null): void
    {
        $key = $this->key($userId);

        if ($scope === null || $scope === SearchScope::All) {
            Redis::connection()->del($key);

            return;
        }

        $remaining = collect(Redis::connection()->lrange($key, 0, self::LIMIT - 1))
            ->filter(function (string $payload) use ($scope): bool {
                $entry = json_decode($payload, true);

                return ! is_array($entry) || ($entry['scope'] ?? null) !== $scope->value;
            })
            ->values();

        Redis::connection()->del($key);

        foreach ($remaining as $payload) {
            Redis::connection()->rpush($key, $payload);
        }
    }

    private function key(int $userId): string
    {
        return self::KEY_PREFIX.$userId;
    }

    private function encode(SearchScope $scope, string $query): string
    {
        return json_encode([
            'scope' => $scope->value,
            'query' => $query,
        ], JSON_THROW_ON_ERROR);
    }
}

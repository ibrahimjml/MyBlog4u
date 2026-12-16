<?php

namespace App\Actions\Search;

use App\Enums\SearchScope;
use App\Jobs\RecordSearchLogJob;
use App\Services\SearchRecentStore;
use Illuminate\Support\Facades\Cache;

class RecordSearchAction
{
    private const MIN_LENGTH = 2;
    private const MAX_LENGTH = 100;

    public function __construct(
        private SearchRecentStore $recent
    ){}

    /**
     * Push a logged-in user's query to Redis and queue the database write.
     */
    public function execute(int $userId, SearchScope $scope, string $query, int $count): void
    {
        $query = $this->normalize($query);

        if (! $this->isValid($query)) {
            return;
        }

        $dedupeKey = sprintf('search_log:%d:%s:%s', $userId, $scope->value, md5($query));

        if (! Cache::add($dedupeKey, true, now()->addSeconds(30))) {
            return;
        }

        $this->recent->push($userId, $scope, $query);

        RecordSearchLogJob::dispatch($userId, $scope->value, $query, max(0, $count));
    }

    private function normalize(string $query): string
    {
        return mb_strtolower(trim((string) preg_replace('/\s+/', ' ', $query)));
    }

    private function isValid(string $query): bool
    {
        $length = mb_strlen($query);

        return $length >= self::MIN_LENGTH && $length <= self::MAX_LENGTH;
    }
}

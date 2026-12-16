<?php

namespace App\Services;

use App\Actions\Search\ClearSearchHistoryAction;
use App\Actions\Search\RecordSearchAction;
use App\Enums\SearchScope;
use App\Queries\SearchRecentQuery;
use Illuminate\Support\Collection;

class SearchHistory
{
    public function __construct(
        private SearchRecentQuery $query,
        private SearchRecentStore $recentStore,
        private RecordSearchAction $recordAction,
        private ClearSearchHistoryAction $clearAction,
    ) {}

    /**
     * Record one search for a single scope (logged-in users only).
     */
    public function record(SearchScope $scope, string $query, int $count, int $userId): void
    {
        $this->recordAction->execute($userId, $scope, $query, $count);
    }

    /**
     * Return recent queries from Redis, falling back to the database.
     */
    public function recent(?SearchScope $scope, int $userId, int $limit = 10): Collection
    {
        $cachedRecent = $this->recentStore->recent($userId, $scope, $limit);

        if ($cachedRecent->isNotEmpty()) {
            return $cachedRecent;
        }

        return $this->query->getRecentSearch($userId, $scope, $limit);
    }

    /**
     * Clear a logged-in user's search history for all or one scope.
     */
    public function clear(?SearchScope $scope, int $userId): void
    {
        $this->clearAction->execute($userId, $scope);
    }
}

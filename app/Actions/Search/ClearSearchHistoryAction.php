<?php

namespace App\Actions\Search;

use App\Enums\SearchScope;
use App\Models\SearchLog;
use App\Services\SearchRecentStore;

class ClearSearchHistoryAction
{
    public function __construct(
        private SearchRecentStore $recent
    ){}

    /**
     * Delete persisted history and the cached recent list for a user/scope.
     */
    public function execute(int $userId, ?SearchScope $scope): void
    {
        SearchLog::query()
            ->where('user_id', $userId)
            ->forScope($scope)
            ->delete();

        $this->recent->clear($userId, $scope);
    }
}

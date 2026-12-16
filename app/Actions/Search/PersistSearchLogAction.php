<?php

namespace App\Actions\Search;

use App\Enums\SearchScope;
use App\Models\SearchLog;

class PersistSearchLogAction
{
    /**
     * Insert a single search log row for a scope.
     */
    public function execute(int $userId, SearchScope $scope, string $query, int $count): SearchLog
    {
        return SearchLog::create([
            'user_id' => $userId,
            'scope' => $scope->value,
            'query' => $query,
            'results_count' => max(0, $count),
        ]);
    }
}

<?php

namespace App\Queries;

use App\Enums\SearchScope;
use App\Models\SearchLog;
use Illuminate\Support\Collection;

class SearchRecentQuery
{
	public function getRecentSearch(int $userId, ?SearchScope $scope, int $limit): Collection
    {
        return SearchLog::query()
            ->where('user_id', $userId)
            ->forScope($scope)
            ->selectRaw('query, MAX(created_at) as last_at')
            ->groupBy('query')
            ->orderByDesc('last_at')
            ->limit($limit)
            ->pluck('query');
    }
}
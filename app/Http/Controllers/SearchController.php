<?php

namespace App\Http\Controllers;

use App\Enums\SearchScope;
use App\Enums\SearchType;
use App\Services\SearchHistory;
use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class SearchController extends Controller
{
    public function __construct(
        private SearchService $searchService,
        private SearchHistory $history,
    ) {}

    public function search(Request $request)
    {
        return $this->searchService->getSearch($request);
    }

    /**
     * Return server-side recent searches for logged-in users.
     */
    public function suggestions(Request $request): JsonResponse
    {
        $data = $request->validate([
            'model' => ['nullable', Rule::enum(SearchScope::class)],
        ]);

        $userId = $request->user()?->id;

        if ($userId === null) {
            return response()->json(['recent' => []]);
        }

        $scope = isset($data['model']) ? SearchScope::from($data['model']) : null;

        return response()->json([
            'recent' => $this->history->recent($scope, $userId),
        ]);
    }

    /**
     * Log one query against a single scope with its combined result count.
     */
    public function log(Request $request): Response
    {
        $data = $request->validate([
            'search' => ['required', 'string', 'min:2', 'max:100'],
            'type' => ['required', Rule::enum(SearchType::class)],
            'counts' => ['nullable', 'array'],
            'counts.*' => ['integer', 'min:0', 'max:1000000'],
        ]);

        $scope = SearchScope::from($data['type']);
        $counts = $data['counts'] ?? [];
        $count = $scope === SearchScope::All
            ? collect(SearchScope::models())->sum(fn (SearchScope $item): int => (int) ($counts[$item->value] ?? 0))
            : (int) ($counts[$scope->value] ?? 0);

        $this->history->record($scope, $data['search'], $count, $request->user()->id);

        return response()->noContent();
    }

    /**
     * Clear a logged-in user's search history for all scopes or one.
     */
    public function clear(Request $request): JsonResponse
    {
        $data = $request->validate([
            'model' => ['nullable', Rule::enum(SearchScope::class)],
        ]);

        $scope = isset($data['model']) ? SearchScope::from($data['model']) : null;

        $this->history->clear($scope, $request->user()->id);

        return response()->json(['cleared' => true]);
    }
}

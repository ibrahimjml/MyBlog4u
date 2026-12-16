<?php

namespace App\Services;

use App\DTOs\PostFilterDTO;
use App\Enums\SearchScope;
use App\Enums\SearchType;
use App\Http\Responses\SearchResponse;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\NewsRepository;
use App\Repositories\Eloquent\PostRepository;
use App\Repositories\Eloquent\TagRepository;
use App\Repositories\Eloquent\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SearchService
{
    public function __construct(
        protected PostRepository $postRepo,
        protected UserRepository $userRepo,
        protected TagRepository $hashtagRepo,
        protected CategoryRepository $categoryRepo,
        protected NewsRepository $newsRepo,
    ) {}

    public function getSearch(Request $request)
    {
        $dto = PostFilterDTO::fromRequest($request);
        $dto = $this->normalizeSearch($dto);

        $limit = $dto->type === SearchType::ALL ? 5 : 10;
        $results = $this->handleSearch($dto, $limit);
        $counts = $this->resultCounts($dto->type, $results);

        if (request()->ajax()) {
            $html = view('partials.search-result-ajax', [
                'results' => $results,
                'searchquery' => $dto->search,
                'type' => $dto->type,
            ])->render();

            return SearchResponse::make($results, $html, $dto->type, $counts);
        }

        abort(404);
    }

    public function handleSearch($dto, int $limit)
    {
        return match ($dto->type) {
            SearchType::POSTS => $this->postRepo->getBySearch($dto, $limit),
            SearchType::TAGS => $this->hashtagRepo->getBySearch($dto, $limit),
            SearchType::CATEGORIES => $this->categoryRepo->getBySearch($dto, $limit),
            SearchType::USERS => $this->userRepo->getBySearch($dto, $limit),
            SearchType::NEWS => $this->newsRepo->getBySearch($dto, $limit),
            SearchType::ALL => [
                'posts' => $this->postRepo->getBySearch($dto, $limit),
                'users' => $this->userRepo->getBySearch($dto, $limit),
                'tags' => $this->hashtagRepo->getBySearch($dto, $limit),
                'categories' => $this->categoryRepo->getBySearch($dto, $limit),
                'news' => $this->newsRepo->getBySearch($dto, $limit),
            ],
        };

    }

    protected function resultCounts(SearchType $type, mixed $results): array
    {
        if ($type !== SearchType::ALL) {
            return [$type->value => $results instanceof Collection 
                ? $results->count() 
                : count($results)];
        }

        $counts = [];

        foreach (SearchScope::models() as $scope) {
            $section = $results[$scope->value] ?? null;
            $counts[$scope->value] = $section instanceof Collection 
                     ? $section->count() 
                     : (int) $section;
        }

        return $counts;
    }

    protected function normalizeSearch(PostFilterDTO $dto): PostFilterDTO
    {
        $search = trim($dto->search ?? '');
        $type = $dto->type;

        if (str_starts_with($search, '#')) {
            $type = SearchType::TAGS;
            $search = ltrim($search, '#');
        }

        if (str_starts_with($search, '@')) {
            $type = SearchType::USERS;
            $search = ltrim($search, '@');
        }

        return new PostFilterDTO(
            search: $search,
            type: $type,
        );
    }
}

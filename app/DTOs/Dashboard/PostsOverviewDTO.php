<?php

namespace App\DTOs\Dashboard;

use App\Enums\Dashboard\PostOverviewSort;
use App\Enums\Dashboard\PostOverviewTab;
use App\Http\Requests\App\PostsOverviewRequest;

final class PostsOverviewDTO
{
    public const DEFAULT_PER_PAGE = 10;

    public function __construct(
        public readonly PostOverviewTab $tab,
        public readonly PostOverviewSort $sort,
        public readonly ?string $search,
        public readonly int $perPage,
        public readonly int $page,
    ) {}

    public static function fromRequest(PostsOverviewRequest $request): self
    {
        $validated = $request->validated();
        $search = trim((string) ($validated['search'] ?? ''));

        return new self(
            tab: PostOverviewTab::tryFrom((string) ($validated['tab'] ?? '')) ?? PostOverviewTab::ALL,
            sort: PostOverviewSort::tryFrom((string) ($validated['sort'] ?? '')) ?? PostOverviewSort::RECENT,
            search: $search !== '' ? $search : null,
            perPage: (int) ($validated['perpage'] ?? self::DEFAULT_PER_PAGE),
            page: (int) ($validated['page'] ?? 1),
        );
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, int|string>
     */
    public function query(array $overrides = []): array
    {
        $params = array_merge([
            'tab' => $this->tab === PostOverviewTab::ALL ? null : $this->tab->value,
            'sort' => $this->sort === PostOverviewSort::RECENT ? null : $this->sort->value,
            'search' => $this->search,
            'perpage' => $this->perPage === self::DEFAULT_PER_PAGE ? null : $this->perPage,
        ], $overrides);

        return array_filter($params, fn ($value) => $value !== null && $value !== '');
    }

    public function cacheKey(): string
    {
        return sprintf(
            'posts_overview:tab:%s:sort:%s:search:%s:perpage:%d:page:%d',
            $this->tab->value,
            $this->sort->value,
            md5(strtolower((string) $this->search)),
            $this->perPage,
            $this->page,
        );
    }
}

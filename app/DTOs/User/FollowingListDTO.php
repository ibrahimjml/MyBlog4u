<?php

namespace App\DTOs\User;

use App\Enums\FollowingTab;
use App\Http\Requests\App\FollowingListRequest;

class FollowingListDTO
{
    public const DEFAULT_PER_PAGE = 12;

    public function __construct(
        public readonly FollowingTab $tab,
        public readonly ?string $search,
        public readonly int $perPage,
        public readonly int $page,
    ) {}

    public static function fromRequest(FollowingListRequest $request, FollowingTab $tab): self
    {
        $search = trim((string) $request->input('search', ''));

        return new self(
            tab: $tab,
            search: $search !== '' ? $search : null,
            perPage: (int) $request->input('perpage', self::DEFAULT_PER_PAGE),
            page: (int) $request->input('page', 1),
        );
    }

    /**
     * @return array<string, int|string>
     */
    public function query(): array
    {
        return array_filter([
            'search'  => $this->search,
            'perpage' => $this->perPage === self::DEFAULT_PER_PAGE ? null : $this->perPage,
        ], fn ($value) => $value !== null);
    }
}

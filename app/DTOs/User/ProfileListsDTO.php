<?php

namespace App\DTOs\User;

use App\Http\Requests\App\ProfileListsRequest;

class ProfileListsDTO
{
    public const DEFAULT_PER_PAGE = 12;

    public const PAGE_NAME = 'lists_page';

    public function __construct(
        public readonly int $perPage,
        public readonly int $page,
    ) {}

    public static function fromRequest(ProfileListsRequest $request): self
    {
        return new self(
            perPage: (int) $request->input('perpage', self::DEFAULT_PER_PAGE),
            page: (int) $request->input(self::PAGE_NAME, 1),
        );
    }

    /**
     * @return array<string, int>
     */
    public function query(): array
    {
        return array_filter([
            'perpage' => $this->perPage === self::DEFAULT_PER_PAGE ? null : $this->perPage,
        ], fn ($value) => $value !== null);
    }
}
